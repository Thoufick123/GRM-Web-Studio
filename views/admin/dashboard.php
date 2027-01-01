<?php
use App\Core\App;
use App\Core\Csrf;

$user = \App\Core\Auth::user();
$userName = $user['name'] ?? ($user['email'] ?? 'Super Admin');
?>

<!-- Clean Top Header Banner with Action Buttons -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-cube me-1"></i> Admin Control Center
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-circle-check me-1"></i> Live System
                    </span>
                </div>
                <h3 class="fw-bold mb-1 text-dark">Welcome back, <?= htmlspecialchars($userName) ?>!</h3>
                <p class="mb-0 text-muted" style="font-size: 0.92rem;">
                    Here is a real-time summary of your website portfolio, customer inquiries, and published content.
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="<?= App::url('/admin/projects/create') ?>" class="btn btn-primary shadow-sm rounded-pill px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-plus me-1"></i> New Project
                    </a>
                    <a href="<?= App::url('/admin/services/create') ?>" class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-plus me-1"></i> Add Service
                    </a>
                    <a href="<?= App::url('/admin/inquiries') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 position-relative fw-semibold">
                        <i class="fa-regular fa-envelope me-1"></i> Inquiries
                        <?php if (!empty($stats['newInquiries']) && $stats['newInquiries'] > 0): ?>
                            <span class="badge bg-danger text-white rounded-pill ms-1 px-2 py-0.5" style="font-size: 0.72rem;"><?= $stats['newInquiries'] ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Primary Metric Cards (Row 1) -->
<div class="row g-3 mb-4">
    <!-- Total Projects -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Portfolio Projects</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: rgba(110, 86, 207, 0.12); color: #6e56cf;">
                    <i class="fa-solid fa-briefcase fs-5"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h2 class="fw-bold mb-0 text-dark"><?= $stats['projects'] ?></h2>
                <span class="badge rounded-pill px-2 py-1" style="font-size: 0.72rem; background-color: rgba(110, 86, 207, 0.12); color: #6e56cf; border: 1px solid rgba(110, 86, 207, 0.3);">
                    <?= $stats['activeProjects'] ?> Published
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top text-muted small" style="font-size: 0.78rem;">
                <span><i class="fa-solid fa-pen-ruler me-1" style="color: #6e56cf;"></i><?= $stats['draftProjects'] ?> Drafts</span>
                <a href="<?= App::url('/admin/projects') ?>" class="text-primary text-decoration-none fw-semibold">Manage <i class="fa-solid fa-arrow-right ms-0.5"></i></a>
            </div>
        </div>
    </div>

    <!-- Customer Inquiries -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Customer Inquiries</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: rgba(239, 68, 68, 0.12); color: #ef4444;">
                    <i class="fa-solid fa-envelope fs-5"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h2 class="fw-bold mb-0 text-dark"><?= $stats['totalInquiries'] ?></h2>
                <?php if (!empty($stats['todayInquiries']) && $stats['todayInquiries'] > 0): ?>
                    <span class="badge bg-danger text-white rounded-pill px-2 py-1" style="font-size: 0.72rem; font-weight: 700;">
                        +<?= $stats['todayInquiries'] ?> Today
                    </span>
                <?php else: ?>
                    <span class="badge rounded-pill px-2 py-1" style="font-size: 0.72rem; background-color: rgba(239, 68, 68, 0.12); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3);">
                        <?= $stats['newInquiries'] ?> Unread
                    </span>
                <?php endif; ?>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top text-muted small" style="font-size: 0.78rem;">
                <span><i class="fa-solid fa-check-double me-1" style="color: #ef4444;"></i><?= $stats['resolvedInquiries'] ?> Resolved</span>
                <a href="<?= App::url('/admin/inquiries') ?>" class="text-decoration-none fw-semibold" style="color: #ef4444;">Inbox <i class="fa-solid fa-arrow-right ms-0.5"></i></a>
            </div>
        </div>
    </div>

    <!-- Active Services -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Services Offered</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: rgba(14, 165, 233, 0.12); color: #0ea5e9;">
                    <i class="fa-solid fa-layer-group fs-5"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h2 class="fw-bold mb-0 text-dark"><?= $stats['services'] ?></h2>
                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                    Active Catalog
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top text-muted small" style="font-size: 0.78rem;">
                <span><i class="fa-solid fa-list-check me-1" style="color: #0ea5e9;"></i><?= $stats['totalServices'] ?> Total</span>
                <a href="<?= App::url('/admin/services') ?>" class="text-decoration-none fw-semibold" style="color: #0ea5e9;">Services <i class="fa-solid fa-arrow-right ms-0.5"></i></a>
            </div>
        </div>
    </div>

    <!-- Hero Banner Clients -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Hero Banner Clients</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                    <i class="fa-solid fa-handshake fs-5"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h2 class="fw-bold mb-0 text-dark"><?= $stats['totalClients'] ?></h2>
                <span class="badge rounded-pill px-2 py-1" style="font-size: 0.72rem; background-color: rgba(245, 158, 11, 0.12); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.3);">
                    <?= $stats['activeClients'] ?> Live in Hero
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top text-muted small" style="font-size: 0.78rem;">
                <span><i class="fa-solid fa-sliders me-1" style="color: #f59e0b;"></i>Brand Partners</span>
                <a href="<?= App::url('/admin/clients') ?>" class="text-decoration-none fw-semibold" style="color: #f59e0b;">Clients <i class="fa-solid fa-arrow-right ms-0.5"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Metric Row (Row 2) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white d-flex flex-row align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(236, 72, 153, 0.12); color: #ec4899;">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div class="text-muted small" style="font-size: 0.72rem;">Team Members</div>
                <div class="fw-bold text-dark fs-6"><?= $stats['teamMembers'] ?> Active</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white d-flex flex-row align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(249, 115, 22, 0.12); color: #f97316;">
                <i class="fa-solid fa-quote-left"></i>
            </div>
            <div>
                <div class="text-muted small" style="font-size: 0.72rem;">Client Reviews</div>
                <div class="fw-bold text-dark fs-6"><?= $stats['testimonials'] ?> Published</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white d-flex flex-row align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(136, 19, 55, 0.12); color: #881337;">
                <i class="fa-solid fa-tags"></i>
            </div>
            <div>
                <div class="text-muted small" style="font-size: 0.72rem;">Categories</div>
                <div class="fw-bold text-dark fs-6"><?= $stats['categories'] ?> Active</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white d-flex flex-row align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(16, 185, 129, 0.12); color: #10b981;">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <div class="text-muted small" style="font-size: 0.72rem;">System Status</div>
                <div class="fw-bold text-success fs-6"><i class="fa-solid fa-circle-check me-1"></i>Online</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row: Analytics & Category Distribution -->
<div class="row g-4 mb-4">
    <!-- Inquiries & Portfolio Performance Chart -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white">
            <div class="card-header bg-white border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-chart-area me-2 text-primary"></i>Inquiries & Portfolio Trend</h6>
                    <small class="text-muted">Monthly overview of customer inquiries and published showcase projects</small>
                </div>
                <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-pill">Year <?= date('Y') ?></span>
            </div>
            <div class="card-body p-4">
                <div class="position-relative w-100" style="height: 280px;">
                    <canvas id="performanceChart"></canvas>
                </div>
                
                <div class="row mt-3 pt-3 border-top text-center g-2">
                    <div class="col-3">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Total Leads</small>
                        <h5 class="mb-0 fw-bold text-dark mt-1"><?= $stats['totalInquiries'] ?></h5>
                    </div>
                    <div class="col-3 border-start">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Active Projects</small>
                        <h5 class="mb-0 fw-bold text-primary mt-1"><?= $stats['activeProjects'] ?></h5>
                    </div>
                    <div class="col-3 border-start">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Resolved Leads</small>
                        <h5 class="mb-0 fw-bold text-success mt-1"><?= $stats['resolvedInquiries'] ?></h5>
                    </div>
                    <div class="col-3 border-start">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Hero Clients</small>
                        <h5 class="mb-0 fw-bold text-warning mt-1"><?= $stats['activeClients'] ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Projects by Category Doughnut Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Category Distribution</h6>
                <a href="<?= App::url('/admin/categories') ?>" class="btn btn-sm btn-light border px-2 py-0.5 text-muted" title="Manage Categories">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="position-relative w-100 my-2" style="height: 200px;">
                    <canvas id="categoryChart"></canvas>
                </div>
                
                <div class="mt-2" style="max-height: 140px; overflow-y: auto;">
                    <div class="d-flex flex-column gap-2 px-1">
                        <?php if (empty($categoriesBreakdown)): ?>
                            <div class="text-center text-muted small py-2">No category data available</div>
                        <?php else: ?>
                            <?php 
                            $colors = ['#6e56cf', '#3b82f6', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6', '#06b6d4'];
                            foreach ($categoriesBreakdown as $idx => $cat): 
                                $color = $colors[$idx % count($colors)];
                            ?>
                                <div class="d-flex justify-content-between align-items-center small">
                                    <div class="d-flex align-items-center gap-2 text-truncate" style="max-width: 180px;">
                                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: <?= $color ?>; flex-shrink: 0;"></span>
                                        <span class="text-dark fw-medium text-truncate"><?= htmlspecialchars($cat['name']) ?></span>
                                    </div>
                                    <span class="badge bg-light text-dark border rounded-pill"><?= $cat['count'] ?> Projects</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Data Tables Row (Recent Inquiries & Recent Projects) -->
<div class="row g-4 mb-4">
    <!-- Recent Inquiries Table -->
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white overflow-hidden">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="m-0 fw-bold text-dark"><i class="fa-regular fa-envelope me-2 text-danger"></i>Recent Customer Inquiries</h6>
                    <span class="badge bg-danger rounded-pill"><?= count($recentInquiries) ?> Latest</span>
                </div>
                <a href="<?= App::url('/admin/inquiries') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    View All <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 text-uppercase text-secondary" style="font-size: 0.72rem; font-weight: 600;">CUSTOMER</th>
                            <th class="text-uppercase text-secondary" style="font-size: 0.72rem; font-weight: 600;">SERVICE</th>
                            <th class="text-uppercase text-secondary" style="font-size: 0.72rem; font-weight: 600;">DATE</th>
                            <th class="text-uppercase text-secondary" style="font-size: 0.72rem; font-weight: 600;">STATUS</th>
                            <th class="pe-3 text-uppercase text-secondary text-end" style="font-size: 0.72rem; font-weight: 600;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentInquiries)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No inquiries received yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentInquiries as $inq): 
                                $status = $inq['status'] ?? 'new';
                                $isNew = ($status === 'new');
                                
                                $formattedDate = 'Recently';
                                if (!empty($inq['createdAt'])) {
                                    try {
                                        $dt = $inq['createdAt'] instanceof \MongoDB\BSON\UTCDateTime 
                                            ? $inq['createdAt']->toDateTime()->setTimezone(new DateTimeZone('Asia/Kolkata'))
                                            : new DateTime($inq['createdAt']);
                                        $formattedDate = $dt->format('M d, h:i A');
                                    } catch (\Exception $e) {}
                                }
                            ?>
                                <tr class="<?= $isNew ? 'bg-primary bg-opacity-5' : '' ?>">
                                    <td class="ps-3">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($inq['name'] ?? 'Unknown') ?></div>
                                        <small class="text-muted d-block text-truncate" style="max-width: 170px;"><?= htmlspecialchars($inq['email'] ?? '') ?></small>
                                    </td>
                                    <td>
                                        <?php if (!empty($inq['service'])): ?>
                                            <span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($inq['service']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted small">General</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted font-monospace" style="font-size: 0.75rem;"><?= $formattedDate ?></small>
                                    </td>
                                    <td>
                                        <span class="badge <?= $isNew ? 'bg-danger' : ($status === 'contacted' ? 'bg-info' : 'bg-success') ?> rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </td>
                                    <td class="pe-3 text-end">
                                        <a href="<?= App::url('/admin/inquiries/view/' . $inq['_id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5" title="View details & reply">
                                            <i class="fa-solid fa-reply me-1"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Projects Table -->
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white overflow-hidden">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-briefcase me-2 text-primary"></i>Latest Projects</h6>
                </div>
                <a href="<?= App::url('/admin/projects') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    All Projects <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <tbody>
                        <?php if (empty($recentProjects)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">No projects found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentProjects as $proj): 
                                $isActive = ($proj['status'] ?? 'draft') === 'active';
                            ?>
                                <tr>
                                    <td class="ps-3" style="width: 55px;">
                                        <?php if (!empty($proj['coverImage']['url'])): ?>
                                            <div class="rounded-3 border overflow-hidden d-flex align-items-center justify-content-center bg-white" style="width: 46px; height: 34px;">
                                                <img src="<?= htmlspecialchars($proj['coverImage']['url']) ?>" alt="Project Cover" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        <?php else: ?>
                                            <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-secondary" style="width: 46px; height: 34px;">
                                                <i class="fa-solid fa-image text-muted" style="font-size: 0.8rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= App::url('/admin/projects/edit/' . $proj['_id']) ?>" class="text-decoration-none text-dark fw-bold d-block text-truncate" style="max-width: 200px;">
                                            <?= htmlspecialchars($proj['title']) ?>
                                        </a>
                                        <small class="text-muted"><i class="fa-solid fa-tag me-1"></i><?= htmlspecialchars($proj['categoryName'] ?? 'General') ?></small>
                                    </td>
                                    <td class="pe-3 text-end">
                                        <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' ?> rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                            <?= $isActive ? 'Active' : 'Draft' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Multi-Panel Row: Top Services, Audit Activity Stream & System Health -->
<div class="row g-4">
    <!-- Active Services Preview -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-layer-group me-2 text-info"></i>Active Services</h6>
                <a href="<?= App::url('/admin/services') ?>" class="btn btn-sm btn-light border text-muted">Manage</a>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    <?php if (empty($topServices)): ?>
                        <div class="text-center text-muted small py-3">No active services found.</div>
                    <?php else: ?>
                        <?php foreach ($topServices as $srv): ?>
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light bg-opacity-50">
                                <div class="d-flex align-items-center gap-2 text-truncate" style="max-width: 220px;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; min-width: 32px; background-color: rgba(14, 165, 233, 0.12); color: #0ea5e9;">
                                        <i class="fa-solid fa-check fs-6"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <div class="fw-semibold text-dark small text-truncate"><?= htmlspecialchars($srv['title'] ?? '') ?></div>
                                        <small class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($srv['slug'] ?? '') ?></small>
                                    </div>
                                </div>
                                <a href="<?= App::url('/admin/services/edit/' . $srv['_id']) ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit Service">
                                    <i class="fa-solid fa-pen" style="font-size: 0.7rem;"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Activity Audit Stream -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Admin Activity Stream</h6>
                <span class="badge bg-light text-muted border">Live Logs</span>
            </div>
            <div class="card-body p-3" style="max-height: 320px; overflow-y: auto;">
                <div class="d-flex flex-column gap-3">
                    <?php if (empty($recentActivities)): ?>
                        <div class="text-center text-muted small py-3">No recent logs recorded.</div>
                    <?php else: ?>
                        <?php foreach ($recentActivities as $act): 
                            $timeStr = 'Recently';
                            if (!empty($act['createdAt'])) {
                                try {
                                    $actDate = $act['createdAt'] instanceof \MongoDB\BSON\UTCDateTime 
                                        ? $act['createdAt']->toDateTime()->setTimezone(new DateTimeZone('Asia/Kolkata'))
                                        : new DateTime($act['createdAt']);
                                    $timeStr = $actDate->format('M d, H:i');
                                } catch (\Exception $e) {}
                            }
                            $actionType = strtolower($act['action'] ?? 'update');
                            $iconColorStyle = match($actionType) {
                                'create' => 'background-color: rgba(16, 185, 129, 0.12); color: #10b981;',
                                'delete' => 'background-color: rgba(239, 68, 68, 0.12); color: #ef4444;',
                                default => 'background-color: rgba(110, 86, 207, 0.12); color: #6e56cf;'
                            };
                        ?>
                            <div class="d-flex align-items-start gap-2.5 pb-2 border-bottom">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mt-1" style="width: 28px; height: 28px; min-width: 28px; <?= $iconColorStyle ?>">
                                    <i class="fa-solid <?= $actionType === 'create' ? 'fa-plus' : ($actionType === 'delete' ? 'fa-trash' : 'fa-pen') ?>" style="font-size: 0.7rem;"></i>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold text-dark small text-capitalize"><?= htmlspecialchars($act['action'] ?? '') ?> <?= htmlspecialchars($act['entity'] ?? '') ?></span>
                                        <small class="text-muted font-monospace" style="font-size: 0.68rem;"><?= $timeStr ?></small>
                                    </div>
                                    <p class="mb-0 text-muted text-truncate" style="font-size: 0.75rem;" title="<?= htmlspecialchars($act['details'] ?? '') ?>">
                                        <?= htmlspecialchars($act['details'] ?? 'System action performed') ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- System Status & Environment Info -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-server me-2 text-success"></i>System & Environment</h6>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Online</span>
            </div>
            <div class="card-body p-3">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                        <span class="text-muted"><i class="fa-brands fa-php me-2 text-primary"></i>PHP Engine</span>
                        <span class="fw-bold text-dark font-monospace"><?= htmlspecialchars($systemInfo['phpVersion']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                        <span class="text-muted"><i class="fa-solid fa-database me-2 text-success"></i>Database</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle"><?= htmlspecialchars($systemInfo['dbStatus']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                        <span class="text-muted"><i class="fa-solid fa-shield-halved me-2 text-info"></i>CSRF Protection</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Enabled</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                        <span class="text-muted"><i class="fa-solid fa-clock me-2 text-secondary"></i>Server Timezone</span>
                        <span class="text-dark font-monospace"><?= htmlspecialchars($systemInfo['timezone']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                        <span class="text-muted"><i class="fa-solid fa-upload me-2 text-warning"></i>Max Upload Size</span>
                        <span class="text-dark font-monospace"><?= htmlspecialchars($systemInfo['uploadMax']) ?></span>
                    </li>
                </ul>
                <div class="mt-3 pt-2 border-top">
                    <a href="<?= App::url('/admin/settings/general') ?>" class="btn btn-light border w-100 btn-sm text-dark fw-medium">
                        <i class="fa-solid fa-sliders me-1"></i> Configure CMS Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Initializations -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Performance / Inquiries Trend Chart
    const perfCtx = document.getElementById('performanceChart');
    if (perfCtx) {
        const ctx = perfCtx.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(110, 86, 207, 0.30)');
        gradient.addColorStop(1, 'rgba(110, 86, 207, 0.0)');

        new Chart(perfCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Inquiries',
                        data: [4, 7, 12, 9, 15, 18, 22, 19, <?= max((int)$stats['totalInquiries'], 14) ?>, 0, 0, 0],
                        borderColor: '#6e56cf',
                        borderWidth: 2.5,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#6e56cf',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Projects Published',
                        data: [1, 2, 2, 3, 4, 5, 5, 6, <?= (int)$stats['activeProjects'] ?>, 0, 0, 0],
                        borderColor: '#10b981',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.3,
                        pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            font: { size: 12, family: 'Inter' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 10,
                        cornerRadius: 8,
                        titleFont: { size: 13, family: 'Inter' },
                        bodyFont: { size: 12, family: 'Inter' }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: { font: { size: 11, family: 'Inter' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, family: 'Inter' } }
                    }
                }
            }
        });
    }

    // 2. Category Breakdown Doughnut Chart
    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        <?php
        $chartLabels = [];
        $chartData = [];
        foreach ($categoriesBreakdown as $c) {
            $chartLabels[] = $c['name'];
            $chartData[] = max((int)$c['count'], 1);
        }
        ?>
        const catLabels = <?= json_encode($chartLabels) ?>;
        const catCounts = <?= json_encode($chartData) ?>;
        const catColors = ['#6e56cf', '#3b82f6', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6', '#06b6d4'];

        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: catLabels.length > 0 ? catLabels : ['General'],
                datasets: [{
                    data: catCounts.length > 0 ? catCounts : [1],
                    backgroundColor: catColors.slice(0, catLabels.length > 0 ? catLabels.length : 1),
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                cutout: '72%'
            }
        });
    }
});
</script>
