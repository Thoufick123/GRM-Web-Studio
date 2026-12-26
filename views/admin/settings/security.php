<?php
use App\Core\App;
use App\Core\Csrf;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">Security Settings</h4>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-lock text-primary me-2"></i>Change Password</h6>
            </div>
            <div class="card-body">
                <form action="<?= App::url('/admin/settings/security') ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                    <input type="hidden" name="change_password" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">New Password</label>
                        <input type="password" name="new_password" class="form-control" minlength="8" required>
                        <div class="form-text">Must be at least 8 characters long.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="8" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-2"></i>Update Password</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-shield-halved text-success me-2"></i>Two-Factor Authentication (2FA)</h6>
            </div>
            <div class="card-body">
                <?php if (empty($admin['two_fa_enabled'])): ?>
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning d-flex align-items-center mb-4">
                        <i class="fa-solid fa-triangle-exclamation fs-4 me-3"></i>
                        <div>
                            <strong>2FA is currently disabled.</strong><br>
                            Enable Two-Factor Authentication to add an extra layer of security to your account.
                        </div>
                    </div>

                    <div class="mb-4 text-center">
                        <p class="small text-muted mb-3">Scan this QR code with your authenticator app (e.g. Google Authenticator, Authy):</p>
                        <div class="d-inline-block p-3 bg-white border rounded mb-3">
                            <img src="<?= htmlspecialchars($qrCodeUrl) ?>" alt="2FA QR Code" width="180" height="180">
                        </div>
                        <p class="small mb-1 text-muted">Or enter this secret manually:</p>
                        <code class="fs-5 bg-light px-3 py-2 rounded d-inline-block text-dark fw-bold" style="letter-spacing: 2px;">
                            <?= htmlspecialchars(implode(' ', str_split($secret, 4))) ?>
                        </code>
                    </div>

                    <hr>

                    <form action="<?= App::url('/admin/settings/security') ?>" method="POST" class="mt-4">
                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                        <input type="hidden" name="enable_2fa" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Verification Code</label>
                            <input type="text" name="totp_code" class="form-control" placeholder="Enter 6-digit code from app" maxlength="6" pattern="\d{6}" required>
                            <div class="form-text">Verify the code from your app to enable 2FA.</div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-success"><i class="fa-solid fa-check me-2"></i>Enable 2FA</button>
                            <a href="<?= App::url('/admin/settings/security?reset_2fa=1') ?>" class="btn btn-sm btn-outline-secondary">Generate New Secret</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success d-flex align-items-center mb-4">
                        <i class="fa-solid fa-shield-check fs-4 me-3"></i>
                        <div>
                            <strong>2FA is currently enabled.</strong><br>
                            Your account is protected by Two-Factor Authentication.
                        </div>
                    </div>

                    <form action="<?= App::url('/admin/settings/security') ?>" method="POST" onsubmit="return confirm('Are you sure you want to disable Two-Factor Authentication? This will make your account less secure.');">
                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                        <input type="hidden" name="disable_2fa" value="1">
                        
                        <p class="text-muted small mb-4">If you disable 2FA, you will only need your password to log in.</p>
                        
                        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-power-off me-2"></i>Disable 2FA</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
