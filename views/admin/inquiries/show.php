<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">View Inquiry</h4>
    <a href="<?= App::url('/admin/inquiries') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold"><?= htmlspecialchars($inquiry['subject'] ?? 'No Subject') ?></h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold fs-5"><?= htmlspecialchars($inquiry['name'] ?? 'Unknown') ?></div>
                        <a href="mailto:<?= htmlspecialchars($inquiry['email'] ?? '') ?>" class="text-decoration-none text-muted"><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($inquiry['email'] ?? '') ?></a>
                    </div>
                    <div class="text-muted small text-end">
                        <?php
                            $formattedDate = 'Unknown Date';
                            if (!empty($inquiry['createdAt'])) {
                                if ($inquiry['createdAt'] instanceof \MongoDB\BSON\UTCDateTime) {
                                    $formattedDate = $inquiry['createdAt']->toDateTime()->setTimezone(new DateTimeZone('Asia/Kolkata'))->format('F j, Y g:i A');
                                } else {
                                    $formattedDate = date('F j, Y g:i A', strtotime((string)$inquiry['createdAt']));
                                }
                            }
                        ?>
                        <i class="fa-regular fa-clock"></i> <?= htmlspecialchars($formattedDate) ?>
                    </div>
                </div>
                
                <div class="row mt-4 mb-2 text-muted" style="font-size: 0.95rem;">
                    <div class="col-md-4 mb-2">
                        <i class="fa-solid fa-layer-group me-2"></i><strong>Service:</strong> <?= htmlspecialchars($inquiry['service'] ?? 'N/A') ?>
                    </div>
                    <?php if (!empty($inquiry['budget'])): ?>
                    <div class="col-md-4 mb-2">
                        <i class="fa-solid fa-dollar-sign me-2"></i><strong>Budget:</strong> <?= htmlspecialchars($inquiry['budget']) ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($inquiry['phone'])): ?>
                    <div class="col-md-4 mb-2">
                        <i class="fa-solid fa-phone me-2"></i><strong>Phone:</strong> <?= htmlspecialchars($inquiry['phone']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <hr>
                
                <div class="mt-4 p-3 bg-light rounded" style="white-space: pre-wrap; font-size: 1.05rem; line-height: 1.6;"><?= htmlspecialchars($inquiry['message'] ?? 'No message content.') ?></div>
            </div>
            
            <?php if (!empty($inquiry['replies']) && is_array($inquiry['replies'])): ?>
                <div class="card-body p-4 border-top">
                    <h6 class="fw-bold mb-4" style="color: var(--admin-text-dark);"><i class="fa-solid fa-clock-rotate-left me-2"></i>Reply History</h6>
                    
                    <div class="replies-timeline position-relative ps-4" style="border-left: 2px solid #e5e7eb;">
                        <?php foreach ($inquiry['replies'] as $reply): ?>
                            <?php
                                $replyDate = 'Unknown Date';
                                if (!empty($reply['sentAt'])) {
                                    if ($reply['sentAt'] instanceof \MongoDB\BSON\UTCDateTime) {
                                        $replyDate = $reply['sentAt']->toDateTime()->setTimezone(new DateTimeZone('Asia/Kolkata'))->format('F j, Y g:i A');
                                    } else {
                                        $replyDate = date('F j, Y g:i A', strtotime((string)$reply['sentAt']));
                                    }
                                }
                            ?>
                            <div class="reply-item mb-4 position-relative">
                                <div class="position-absolute" style="left: -1.9rem; top: 0; width: 14px; height: 14px; border-radius: 50%; background: var(--bs-primary); border: 2px solid white;"></div>
                                <div class="d-flex justify-content-between mb-2">
                                    <div class="fw-bold" style="color: var(--admin-text-dark);"><?= htmlspecialchars($reply['sentBy'] ?? 'Admin') ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($replyDate) ?></div>
                                </div>
                                <div class="p-3 bg-light rounded text-muted" style="white-space: pre-wrap; font-size: 0.95rem;"><?= htmlspecialchars($reply['message'] ?? '') ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="card-footer bg-white py-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#replyModal">
                    <i class="fa-solid fa-reply me-1"></i> Reply via Email
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Update Status</h5>
                <form action="<?= App::url('/admin/inquiries/status/' . $inquiry['_id']) ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                    <div class="mb-3">
                        <select class="form-select" name="status">
                            <option value="new" <?= ($inquiry['status'] ?? '') === 'new' ? 'selected' : '' ?>>New</option>
                            <option value="contacted" <?= ($inquiry['status'] ?? '') === 'contacted' ? 'selected' : '' ?>>Read / Contacted</option>
                            <option value="resolved" <?= ($inquiry['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="color: var(--admin-text-dark);">Reply to <?= htmlspecialchars($inquiry['name']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= App::url('/admin/inquiries/reply/' . $inquiry['_id']) ?>" method="POST" onsubmit="submitReply(event)">
                <div class="modal-body">
                    <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                    <div class="mb-3 text-start">
                        <label class="form-label text-muted">To:</label>
                        <div style="color: var(--admin-text-dark);"><?= htmlspecialchars($inquiry['email']) ?></div>
                    </div>
                    <div class="mb-3 text-start">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="message" class="form-label mb-0 text-muted">Message</label>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0" onclick="document.getElementById('message').value = 'Thank you for reaching out to us regarding your interest in <?= htmlspecialchars(addslashes($inquiry['service'] ?: 'our services')) ?>.\n\nWe have received your inquiry and our team is currently reviewing your request. We will get back to you within 24-48 hours with more information.\n\nIf you have any urgent questions, please feel free to reply directly to this email.\n\nBest regards,\nCustomer Success Team';">
                                <i class="fa-solid fa-bolt me-1"></i> Quick Template
                            </button>
                        </div>
                        <textarea class="form-control" id="message" name="message" rows="8" required placeholder="Type your custom reply here, or click 'Quick Template' above to auto-fill..."></textarea>
                        <small class="form-text text-muted mt-2 d-block">This will securely send the email using the configured SMTP server and log it below.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-regular fa-paper-plane me-1"></i> Send Reply</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function submitReply(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    
    // Change button state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalContent = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Sending...';
    submitBtn.disabled = true;

    // Submit form via fetch to send email and log it
    fetch(form.action, {
        method: 'POST',
        body: formData,
        redirect: 'follow'
    }).then(response => {
        if (response.ok || response.redirected) {
             window.location.reload();
        } else {
             throw new Error('Server error');
        }
    }).catch(() => {
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
        alert('Failed to send reply. Please try again.');
    });
}
</script>
