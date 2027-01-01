<?php
use App\Core\App;
use App\Core\Csrf;

$hasActiveFilter = !empty($status) || !empty($service) || !empty($search);
?>

<div class="d-flex justify-content-between align-items-center mb-4 mt-3 flex-wrap gap-2">
    <div>
        <h4 class="m-0 fw-bold" style="color: var(--admin-text-dark); font-size: 1.4rem;">
            <i class="fa-solid fa-inbox text-primary me-2"></i>Contact Inquiries
        </h4>
        <small class="text-muted">Track, manage and respond to incoming customer requests</small>
    </div>
    
    <?php if ($hasActiveFilter): ?>
        <a href="<?= App::url('/admin/inquiries') ?>" class="btn btn-sm btn-outline-danger px-3 py-2" style="border-radius: 8px;">
            <i class="fa-solid fa-xmark me-1"></i> Clear Filters
        </a>
    <?php endif; ?>
</div>

<!-- Small Filter Cards Grid -->
<div class="row g-3 mb-4">
    <!-- Total Inquiries Card -->
    <div class="col-6 col-md-3">
        <a href="<?= App::url('/admin/inquiries') ?><?= !empty($search) ? '?q='.urlencode($search) : '' ?>" class="text-decoration-none">
            <div class="card h-100 border transition-all filter-metric-card <?= empty($status) ? 'active-filter-card' : '' ?>" style="border-radius: 14px; cursor: pointer;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">All Inquiries</span>
                        <h3 class="fw-bold m-0 mt-1" style="color: var(--admin-text-dark); font-size: 1.6rem;"><?= $stats['total'] ?? 0 ?></h3>
                        <small class="text-muted" style="font-size: 0.75rem;">Total received</small>
                    </div>
                    <div class="filter-card-icon" style="background-color: #ede9fe; color: #7c3aed;">
                        <i class="fa-solid fa-inbox"></i>
                    </div>
                </div>
                <?php if (empty($status)): ?>
                    <div class="active-indicator" style="background-color: #7c3aed;"></div>
                <?php endif; ?>
            </div>
        </a>
    </div>

    <!-- New Inquiries Card -->
    <div class="col-6 col-md-3">
        <a href="<?= App::url('/admin/inquiries?status=new') ?><?= !empty($search) ? '&q='.urlencode($search) : '' ?>" class="text-decoration-none">
            <div class="card h-100 border transition-all filter-metric-card <?= ($status === 'new') ? 'active-filter-card' : '' ?>" style="border-radius: 14px; cursor: pointer;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-warning text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">New / Unread</span>
                        <h3 class="fw-bold m-0 mt-1" style="color: #d97706; font-size: 1.6rem;"><?= $stats['new'] ?? 0 ?></h3>
                        <small class="text-muted" style="font-size: 0.75rem;">Requires reply</small>
                    </div>
                    <div class="filter-card-icon" style="background-color: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                </div>
                <?php if ($status === 'new'): ?>
                    <div class="active-indicator" style="background-color: #d97706;"></div>
                <?php endif; ?>
            </div>
        </a>
    </div>

    <!-- Contacted Inquiries Card -->
    <div class="col-6 col-md-3">
        <a href="<?= App::url('/admin/inquiries?status=contacted') ?><?= !empty($search) ? '&q='.urlencode($search) : '' ?>" class="text-decoration-none">
            <div class="card h-100 border transition-all filter-metric-card <?= ($status === 'contacted') ? 'active-filter-card' : '' ?>" style="border-radius: 14px; cursor: pointer;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-primary text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Contacted</span>
                        <h3 class="fw-bold m-0 mt-1" style="color: #2563eb; font-size: 1.6rem;"><?= $stats['contacted'] ?? 0 ?></h3>
                        <small class="text-muted" style="font-size: 0.75rem;">In communication</small>
                    </div>
                    <div class="filter-card-icon" style="background-color: #dbeafe; color: #2563eb;">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                </div>
                <?php if ($status === 'contacted'): ?>
                    <div class="active-indicator" style="background-color: #2563eb;"></div>
                <?php endif; ?>
            </div>
        </a>
    </div>

    <!-- Resolved Inquiries Card -->
    <div class="col-6 col-md-3">
        <a href="<?= App::url('/admin/inquiries?status=resolved') ?><?= !empty($search) ? '&q='.urlencode($search) : '' ?>" class="text-decoration-none">
            <div class="card h-100 border transition-all filter-metric-card <?= ($status === 'resolved') ? 'active-filter-card' : '' ?>" style="border-radius: 14px; cursor: pointer;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-success text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Resolved</span>
                        <h3 class="fw-bold m-0 mt-1" style="color: #059669; font-size: 1.6rem;"><?= $stats['resolved'] ?? 0 ?></h3>
                        <small class="text-muted" style="font-size: 0.75rem;">Completed leads</small>
                    </div>
                    <div class="filter-card-icon" style="background-color: #d1fae5; color: #059669;">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <?php if ($status === 'resolved'): ?>
                    <div class="active-indicator" style="background-color: #059669;"></div>
                <?php endif; ?>
            </div>
        </a>
    </div>
</div>

<!-- Main Table Card -->
<div class="card p-4 shadow-sm border-0" style="border-radius: 16px;">
    <!-- Filter Toolbar -->
    <div class="mb-4 pb-3 border-bottom">
        <form action="<?= App::url('/admin/inquiries') ?>" method="GET" class="row g-2 align-items-center" id="inquiryFilterForm">
            <!-- Search Input -->
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 8px 0 0 8px; color: #9ca3af;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" id="inquirySearchInput" name="q" class="form-control border-start-0" placeholder="Search name, email, phone, company..." value="<?= htmlspecialchars($search ?? '') ?>" style="border-radius: 0 8px 8px 0; border-color: #e5e7eb;">
                    <?php if (!empty($search)): ?>
                        <button type="button" class="btn btn-link text-muted position-absolute end-0 top-50 translate-middle-y z-3 text-decoration-none" onclick="document.getElementById('inquirySearchInput').value=''; document.getElementById('inquiryFilterForm').submit();" title="Clear search">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Status Dropdown (Instant Auto-Submit on Change) -->
            <div class="col-6 col-md-3">
                <div style="position: relative;">
                    <i class="fa-regular fa-circle-check position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; z-index: 5;"></i>
                    <select name="status" class="form-select bg-white" onchange="this.form.submit()" style="padding-left: 2.2rem; border-radius: 8px; border-color: #e5e7eb; cursor: pointer;">
                        <option value="">All Statuses</option>
                        <option value="new" <?= ($status === 'new') ? 'selected' : '' ?>>New / Unread</option>
                        <option value="contacted" <?= ($status === 'contacted') ? 'selected' : '' ?>>Contacted</option>
                        <option value="resolved" <?= ($status === 'resolved') ? 'selected' : '' ?>>Resolved</option>
                    </select>
                </div>
            </div>

            <!-- Service Dropdown (Instant Auto-Submit on Change) -->
            <div class="col-6 col-md-3">
                <div style="position: relative;">
                    <i class="fa-solid fa-layer-group position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; z-index: 5;"></i>
                    <select name="service" class="form-select bg-white" onchange="this.form.submit()" style="padding-left: 2.2rem; border-radius: 8px; border-color: #e5e7eb; cursor: pointer;">
                        <option value="">All Services</option>
                        <?php foreach ($servicesList as $srvItem): ?>
                            <option value="<?= htmlspecialchars($srvItem) ?>" <?= ($service === $srvItem) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($srvItem) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn text-white w-100 d-flex align-items-center justify-content-center gap-1" style="background-color: var(--admin-sidebar-active, #4f46e5); border-radius: 8px; font-weight: 500; height: 38px;">
                    <i class="fa-solid fa-filter" style="font-size: 0.8rem;"></i> Filter
                </button>
                <?php if ($hasActiveFilter): ?>
                    <a href="<?= App::url('/admin/inquiries') ?>" class="btn btn-light border" style="border-radius: 8px; height: 38px;" title="Reset All Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Inquiries Table -->
    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead>
                <tr class="table-light">
                    <th style="font-weight: 600; font-size: 0.75rem; text-transform: uppercase; color: #6b7280;">DATE & TIME</th>
                    <th style="font-weight: 600; font-size: 0.75rem; text-transform: uppercase; color: #6b7280;">NAME</th>
                    <th style="font-weight: 600; font-size: 0.75rem; text-transform: uppercase; color: #6b7280;">EMAIL & PHONE</th>
                    <th style="font-weight: 600; font-size: 0.75rem; text-transform: uppercase; color: #6b7280;">SERVICE</th>
                    <th style="font-weight: 600; font-size: 0.75rem; text-transform: uppercase; color: #6b7280;">STATUS</th>
                    <th style="font-weight: 600; font-size: 0.75rem; text-transform: uppercase; color: #6b7280; text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($inquiries['items'])): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center">
                                <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 1.5rem; margin-bottom: 1rem;">
                                    <i class="fa-solid fa-inbox"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">No Inquiries Found</h6>
                                <p class="text-muted small mb-3">No contact inquiries matched your current filter criteria.</p>
                                <?php if ($hasActiveFilter): ?>
                                    <a href="<?= App::url('/admin/inquiries') ?>" class="btn btn-sm btn-primary" style="border-radius: 8px;">
                                        <i class="fa-solid fa-rotate-left me-1"></i> Reset All Filters
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($inquiries['items'] as $inquiry): ?>
                        <?php 
                            // Fix Date Parsing
                            $dateStr = 'now';
                            if (!empty($inquiry['createdAt'])) {
                                if ($inquiry['createdAt'] instanceof \MongoDB\BSON\UTCDateTime) {
                                    $dateStr = $inquiry['createdAt']->toDateTime()->setTimezone(new DateTimeZone('Asia/Kolkata'))->format('c');
                                } else {
                                    $dateStr = (string)$inquiry['createdAt'];
                                }
                            }
                            
                            // Determine Service Class
                            $srv = strtolower($inquiry['service'] ?? '');
                            if (str_contains($srv, 'web')) $srvClass = 'service-web';
                            elseif (str_contains($srv, 'app')) $srvClass = 'service-ui';
                            elseif (str_contains($srv, 'design') || str_contains($srv, 'ui')) $srvClass = 'service-ui';
                            elseif (str_contains($srv, 'other')) $srvClass = 'service-other';
                            else $srvClass = 'service-general';

                            $inqStatus = strtolower($inquiry['status'] ?? 'new');
                        ?>
                        <tr>
                            <!-- Date & Time -->
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="date-icon" style="width: 36px; height: 36px; border-radius: 8px; background-color: #f3f4f6; color: #6b7280; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                                        <i class="fa-regular fa-calendar-days"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color: var(--admin-text-dark); font-size: 0.88rem;"><?= htmlspecialchars(date('M j, Y', strtotime($dateStr))) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars(date('g:i A', strtotime($dateStr))) ?></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Name & Company -->
                            <td>
                                <div class="fw-bold" style="color: var(--admin-text-dark); font-size: 0.92rem;">
                                    <?= htmlspecialchars($inquiry['name'] ?? 'Unknown') ?>
                                </div>
                                <?php if (!empty($inquiry['company'])): ?>
                                    <small class="text-muted"><i class="fa-regular fa-building me-1"></i><?= htmlspecialchars($inquiry['company']) ?></small>
                                <?php endif; ?>
                            </td>

                            <!-- Email & Phone -->
                            <td>
                                <div>
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= htmlspecialchars($inquiry['email'] ?? '') ?>" target="_blank" style="color: var(--bs-primary, #4f46e5); text-decoration: none; font-weight: 500; font-size: 0.88rem;">
                                        <?= htmlspecialchars($inquiry['email'] ?? '') ?>
                                    </a>
                                </div>
                                <?php if (!empty($inquiry['phone'])): ?>
                                    <small class="text-muted"><i class="fa-solid fa-phone me-1"></i><?= htmlspecialchars($inquiry['phone']) ?></small>
                                <?php endif; ?>
                            </td>

                            <!-- Service -->
                            <td>
                                <span class="pill-badge <?= $srvClass ?>"><?= htmlspecialchars($inquiry['service'] ?: 'General Inquiry') ?></span>
                            </td>

                            <!-- Status with Quick Change Menu -->
                            <td>
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-sm p-0 border-0 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow: none;">
                                        <span class="pill-badge status-<?= $inqStatus ?>">
                                            <i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i>
                                            <?= ucfirst($inqStatus) ?>
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu shadow-sm border" style="border-radius: 10px; font-size: 0.85rem;">
                                        <li><h6 class="dropdown-header text-uppercase" style="font-size: 0.65rem;">Change Status</h6></li>
                                        <li>
                                            <form action="<?= App::url('/admin/inquiries/status/' . $inquiry['_id']) ?>" method="POST">
                                                <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                                <input type="hidden" name="status" value="new">
                                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 <?= $inqStatus === 'new' ? 'active' : '' ?>">
                                                    <span class="badge rounded-pill bg-warning text-dark">&nbsp;</span> Mark as New
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="<?= App::url('/admin/inquiries/status/' . $inquiry['_id']) ?>" method="POST">
                                                <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                                <input type="hidden" name="status" value="contacted">
                                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 <?= $inqStatus === 'contacted' ? 'active' : '' ?>">
                                                    <span class="badge rounded-pill bg-primary">&nbsp;</span> Mark as Contacted
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="<?= App::url('/admin/inquiries/status/' . $inquiry['_id']) ?>" method="POST">
                                                <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                                <input type="hidden" name="status" value="resolved">
                                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 <?= ($inqStatus === 'resolved' || $inqStatus === 'closed') ? 'active' : '' ?>">
                                                    <span class="badge rounded-pill bg-success">&nbsp;</span> Mark as Resolved
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 align-items-center justify-content-end">
                                    <a href="<?= App::url('/admin/inquiries/view/' . $inquiry['_id']) ?>" class="btn btn-sm btn-outline-info" title="View Full Details"><i class="fa-solid fa-eye"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-primary" title="Reply via Email" data-bs-toggle="modal" data-bs-target="#replyModal<?= $inquiry['_id'] ?>">
                                        <i class="fa-regular fa-envelope"></i>
                                    </button>
                                    <form action="<?= App::url('/admin/inquiries/delete/' . $inquiry['_id']) ?>" method="POST" class="d-inline m-0" onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                                
                                <!-- Reply Modal -->
                                <div class="modal fade" id="replyModal<?= $inquiry['_id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px;">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold" style="color: var(--admin-text-dark);"><i class="fa-solid fa-paper-plane text-primary me-2"></i>Reply to <?= htmlspecialchars($inquiry['name']) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="<?= App::url('/admin/inquiries/reply/' . $inquiry['_id']) ?>" method="POST" onsubmit="submitAndOpenGmail(event, '<?= htmlspecialchars(addslashes($inquiry['email'])) ?>', '<?= htmlspecialchars(addslashes($inquiry['service'] ?? 'Your Inquiry')) ?>')">
                                                <div class="modal-body text-start">
                                                    <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">RECIPIENT EMAIL</label>
                                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($inquiry['email']) ?></div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <label for="message<?= $inquiry['_id'] ?>" class="form-label mb-0 text-muted small fw-bold">MESSAGE</label>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0" style="font-size: 0.75rem;" onclick="document.getElementById('message<?= $inquiry['_id'] ?>').value = 'Thank you for reaching out to us regarding your interest in <?= htmlspecialchars(addslashes($inquiry['service'] ?: 'our services')) ?>.\n\nWe have received your inquiry and our team is currently reviewing your request. We will get back to you within 24-48 hours with more information.\n\nIf you have any urgent questions, please feel free to reply directly to this email.\n\nBest regards,\nGRM Web Studio Team';">
                                                                <i class="fa-solid fa-bolt me-1"></i> Quick Template
                                                            </button>
                                                        </div>
                                                        <textarea class="form-control" id="message<?= $inquiry['_id'] ?>" name="message" rows="9" required placeholder="Type your reply message here..."></textarea>
                                                        <small class="form-text text-muted mt-2 d-block">This sends the email directly and logs the reply in the inquiry history.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top-0">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-paper-plane me-1"></i> Send & Log Reply</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top flex-wrap gap-2">
        <div class="text-muted" style="font-size: 0.85rem;">
            <?php
            $total = $inquiries['total'] ?? 0;
            $perPage = $inquiries['perPage'] ?? 15;
            $currPage = $inquiries['page'] ?? 1;
            $start = ($total > 0) ? (($currPage - 1) * $perPage) + 1 : 0;
            $end = min($start + $perPage - 1, $total);
            
            $queryUrl = '';
            if (!empty($status)) $queryUrl .= '&status=' . urlencode($status);
            if (!empty($service)) $queryUrl .= '&service=' . urlencode($service);
            if (!empty($search)) $queryUrl .= '&q=' . urlencode($search);
            ?>
            Showing <?= $start ?> to <?= $end ?> of <?= $total ?> results
        </div>
        
        <?php if (isset($inquiries['totalPages']) && $inquiries['totalPages'] > 1): ?>
            <nav>
                <ul class="pagination square-pagination mb-0 gap-1">
                    <li class="page-item <?= ($currPage <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= max(1, $currPage - 1) ?><?= $queryUrl ?>"><i class="fa-solid fa-chevron-left"></i></a>
                    </li>
                    <?php for ($i = 1; $i <= $inquiries['totalPages']; $i++): ?>
                        <li class="page-item <?= $i === $currPage ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?><?= $queryUrl ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($currPage >= $inquiries['totalPages']) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= min($inquiries['totalPages'], $currPage + 1) ?><?= $queryUrl ?>"><i class="fa-solid fa-chevron-right"></i></a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<style>
/* Filter Metric Cards */
.filter-metric-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    position: relative;
    overflow: hidden;
    background: #ffffff;
}
.filter-metric-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    border-color: #cbd5e1;
}
.filter-card-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}
.active-filter-card {
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2), 0 8px 20px rgba(0,0,0,0.05);
}
.active-indicator {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
}

/* Pill Badges */
.pill-badge {
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
}
.status-new {
    background-color: #fef3c7;
    color: #b45309;
}
.status-contacted {
    background-color: #dbeafe;
    color: #1d4ed8;
}
.status-resolved, .status-closed {
    background-color: #d1fae5;
    color: #047857;
}

.service-web {
    background-color: #dcfce7;
    color: #15803d;
}
.service-ui {
    background-color: #ede9fe;
    color: #6d28d9;
}
.service-other {
    background-color: #f3f4f6;
    color: #4b5563;
}
.service-general {
    background-color: #f1f5f9;
    color: #334155;
}

/* Action Buttons */
.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}
.btn-view {
    background-color: #ede9fe;
    color: #7c3aed;
}
.btn-view:hover {
    background-color: #ddd6fe;
    color: #6d28d9;
}
.btn-mail {
    background-color: #dbeafe;
    color: #2563eb;
}
.btn-mail:hover {
    background-color: #bfdbfe;
    color: #1d4ed8;
}
.btn-trash {
    background-color: #fee2e2;
    color: #dc2626;
}
.btn-trash:hover {
    background-color: #fecaca;
    color: #b91c1c;
}
</style>

<script>
// Debounced auto-submit for search input
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('inquirySearchInput');
    const filterForm = document.getElementById('inquiryFilterForm');
    
    if (searchInput && filterForm) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                filterForm.submit();
            }, 600);
        });
        
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                filterForm.submit();
            }
        });
    }
});

function submitAndOpenGmail(e, email, subject) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    
    // Change button state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalContent = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Sending...';
    submitBtn.disabled = true;

    // Submit form via fetch
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    }).then(response => {
        window.location.reload();
    }).catch(() => {
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
        alert('Failed to send reply. Please try again.');
    });
}
</script>
