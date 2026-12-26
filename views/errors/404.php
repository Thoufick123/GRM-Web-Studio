<?php
use App\Core\App;
$seo = ['title' => '404 - Page Not Found'];
?>
<section class="section hero" style="min-height: 70vh; text-align: center;">
    <div class="container reveal">
        <h1 style="font-size: clamp(4rem, 10vw, 8rem); color: var(--color-primary); margin-bottom: 0;">404</h1>
        <h2 style="margin-bottom: 2rem;">Page Not Found</h2>
        <p style="font-size: 1.25rem; max-width: 500px; margin: 0 auto 3rem; color: var(--color-text-secondary);">
            The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>
        <a href="<?= App::url('/') ?>" class="btn btn-primary btn-glow">Return Home</a>
    </div>
</section>
