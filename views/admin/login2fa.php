<?php
use App\Core\App;
use App\Core\Csrf;
use App\Core\Session;
?>
<style>
    body { background: #0f172a; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    .otp-card {
        background: #1e293b;
        border-radius: 20px;
        padding: 3rem;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        text-align: center;
    }
    .otp-icon { width: 72px; height: 72px; background: linear-gradient(135deg,#6366f1,#8b5cf6); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2rem; color: #fff; }
    h2 { color: #f1f5f9; font-weight: 700; margin-bottom: .5rem; }
    p  { color: #94a3b8; font-size: .9rem; margin-bottom: 2rem; }
    .otp-input {
        font-size: 2rem;
        font-weight: 700;
        letter-spacing: 0.5rem;
        text-align: center;
        border: 2px solid #334155;
        background: #0f172a;
        color: #f1f5f9;
        border-radius: 12px;
        padding: 1rem;
        width: 100%;
        margin-bottom: 1.5rem;
        outline: none;
        transition: border 0.2s;
    }
    .otp-input:focus { border-color: #6366f1; }
    .btn-verify { background: linear-gradient(135deg,#6366f1,#8b5cf6); color: #fff; border: none; padding: .85rem; border-radius: 10px; font-weight: 600; width: 100%; font-size: 1rem; cursor: pointer; transition: opacity .2s; }
    .btn-verify:hover { opacity: .9; }
    .back-link { display: block; margin-top: 1rem; color: #64748b; font-size: .85rem; text-decoration: none; }
    .back-link:hover { color: #94a3b8; }
    .alert-danger { background: rgba(239,68,68,.15); border: 1px solid rgba(239,68,68,.3); color: #fca5a5; border-radius: 10px; padding: .75rem 1rem; margin-bottom: 1rem; font-size: .875rem; }
</style>

<div class="otp-card">
    <div class="otp-icon"><i class="fa-solid fa-shield-halved"></i></div>
    <h2>Two-Factor Verification</h2>
    <p>Open your authenticator app and enter the 6-digit code for your GRM Admin account.</p>

    <?php if (Session::hasFlash('error')): ?>
        <div class="alert-danger">
            <?php foreach (Session::getFlash('error') as $msg): ?>
                <div><i class="fa-solid fa-circle-exclamation me-1"></i><?= htmlspecialchars($msg) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= App::url('/admin/login') ?>" method="POST">
        <?= Csrf::field() ?>
        <input type="hidden" name="email" value="">
        <input type="hidden" name="password" value="">
        <input type="text" name="totp_code" class="otp-input" placeholder="000000"
               maxlength="6" pattern="\d{6}" inputmode="numeric" autocomplete="one-time-code" autofocus required>
        <button type="submit" class="btn-verify">
            <i class="fa-solid fa-unlock me-2"></i>Verify Code
        </button>
    </form>
    <a href="<?= App::url('/admin/login') ?>" class="back-link">← Back to login</a>
</div>
