<?php
use App\Core\App;
use App\Core\Session;
$oldEmail = Session::oldInput('email', '');
?>
<style>
    .login-container {
        max-width: 1000px;
        width: 100%;
        height: calc(100vh - 4rem);
        margin: 2rem;
        background: var(--color-bg-card, #fff);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        transition: background 0.3s ease;
    }
    .login-left {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        padding: 3rem;
        position: relative;
        overflow: hidden;
    }
    /* Decorative background elements */
    .login-left::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -10%;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.05);
        z-index: 0;
    }
    .login-left::after {
        content: '';
        position: absolute;
        bottom: -5%;
        left: -5%;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.05);
        z-index: 0;
    }
    .login-left-content {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .login-logo img {
        height: 50px;
        margin-bottom: 10px;
    }
    .login-logo-text {
        font-size: 1.25rem;
        font-weight: 600;
        letter-spacing: 2px;
        margin-bottom: 5px;
    }
    .login-logo-subtext {
        font-size: 0.75rem;
        letter-spacing: 1px;
        color: rgba(255,255,255,0.6);
        text-transform: uppercase;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .login-logo-subtext::before, .login-logo-subtext::after {
        content: '';
        height: 1px;
        width: 30px;
        background: rgba(255,255,255,0.3);
    }
    .login-illustration {
        max-width: 100%;
        height: auto;
        margin-top: 2rem;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
    }
    .login-right {
        padding: 3.5rem 4.5rem;
        background: var(--color-bg-card, #fff);
        overflow-y: auto;
    }
    .form-control {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        background-color: var(--color-bg-elevated);
        border: 1px solid var(--color-border);
        color: var(--color-text-primary);
    }
    .form-control:focus {
        background-color: var(--color-bg-card);
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        color: var(--color-text-primary);
    }
    .input-group-text {
        background-color: var(--color-bg-elevated);
        border-color: var(--color-border);
        color: var(--color-text-muted);
        border-radius: 8px;
    }
    .input-group .form-control {
        border-left: none;
    }
    .input-group .input-group-text:first-child {
        border-right: none;
    }
    .input-group-text.eye-icon {
        background-color: var(--color-bg-elevated);
        border-left: none;
        cursor: pointer;
    }
    .btn-primary {
        background-color: #0d6efd;
        border: none;
        padding: 0.75rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }
    .btn-outline-secondary {
        border: 1px solid var(--color-border);
        color: var(--color-text-secondary);
        border-radius: 8px;
        padding: 0.75rem;
        background: var(--color-bg-card);
    }
    .btn-outline-secondary:hover {
        background: var(--color-bg-elevated);
        color: var(--color-text-primary);
    }
    .separator {
        display: flex;
        align-items: center;
        text-align: center;
        color: var(--color-text-muted);
        margin: 1.5rem 0;
        font-size: 0.875rem;
    }
    .separator::before,
    .separator::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid var(--color-border);
    }
    .separator:not(:empty)::before {
        margin-right: .5em;
    }
    .separator:not(:empty)::after {
        margin-left: .5em;
    }
    
    /* Override Bootstrap text colors for dark mode */
    .text-dark {
        color: var(--color-text-primary) !important;
    }
    .text-muted {
        color: var(--color-text-secondary) !important;
    }
    .form-label {
        color: var(--color-text-primary) !important;
    }
    @media (max-width: 991px) {
        .login-left {
            display: none;
        }
        .login-right {
            padding: 2.5rem;
        }
    }
</style>

<div class="login-container">
    <div class="row g-0 h-100 flex-grow-1">
        <!-- Left Side (Hidden on mobile) -->
        <div class="col-lg-5 login-left d-none d-lg-block p-0">
            <img src="<?= App::asset('images/grm-login-logo.png') ?>" alt="Dashboard Illustration" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        
        <!-- Right Side -->
        <div class="col-lg-7 login-right">
            <div class="text-center d-lg-none mb-4">
                 <img src="<?= App::asset('images/grm-logo.jpeg') ?>" alt="GRM Web Studio" style="height: 50px; border-radius:8px; margin-bottom: 10px;">
                 <h4 class="fw-bold">Admin Login</h4>
            </div>
            
            <div class="text-center d-none d-lg-block mb-4">
                <img src="<?= App::asset('images/grm-logo.jpeg') ?>" alt="GRM" style="height: 60px; margin-bottom: 1rem; border-radius:8px;">
                <h3 class="fw-bold text-dark">Admin Login</h3>
                <p class="text-muted small">Enter your credentials to access the panel</p>
            </div>

            <?php if (Session::hasFlash('error')): ?>
                <div class="alert alert-danger py-2 border-0 bg-danger bg-opacity-10 text-danger">
                    <?php foreach (Session::getFlash('error') as $msg): ?>
                        <div class="small"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($msg) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (Session::hasFlash('success')): ?>
                <div class="alert alert-success py-2 border-0 bg-success bg-opacity-10 text-success">
                    <?php foreach (Session::getFlash('success') as $msg): ?>
                        <div class="small"><i class="fa-solid fa-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= App::url('/admin/login') ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= \App\Core\Csrf::token() ?>">
                
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-dark">Email address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($oldEmail) ?>" placeholder="Enter your email id" required autofocus>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small text-dark">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        <span class="input-group-text eye-icon" id="togglePassword"><i class="fa-regular fa-eye"></i></span>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label text-muted small" for="remember">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="text-decoration-none small fw-semibold" style="color: #0d6efd;">Forgot password?</a>
                </div>
                
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary d-flex justify-content-center align-items-center gap-2">
                        Login <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
                
                <div class="separator">or</div>
                
                <div class="d-grid mb-4">
                    <a href="<?= App::url('/') ?>" class="btn btn-outline-secondary d-flex justify-content-center align-items-center gap-2">
                        <i class="fa-solid fa-globe"></i> Back to Website
                    </a>
                </div>
                
                <div class="text-center mt-3 text-muted" style="font-size: 0.8rem;">
                    <i class="fa-solid fa-shield-halved me-1"></i> Secure access to your admin panel
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function (e) {
                // Prevent any default behavior
                e.preventDefault();
                
                // Toggle the type attribute
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle the icon class
                const icon = this.querySelector('i');
                if (icon) {
                    if (type === 'text') {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                }
            });
        }
    });
</script>
