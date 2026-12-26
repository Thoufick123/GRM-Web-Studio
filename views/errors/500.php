<?php
use App\Core\App;
$seo = ['title' => '500 - Server Error'];
?>
<section class="section hero" style="min-height: 70vh; text-align: center;">
    <div class="container reveal">
        <h1 style="font-size: clamp(4rem, 10vw, 8rem); color: var(--color-danger); margin-bottom: 0;">500</h1>
        <h2 style="margin-bottom: 2rem;">Server Error</h2>
        <p style="font-size: 1.25rem; max-width: 500px; margin: 0 auto 3rem; color: var(--color-text-secondary);">
            Oops, something went wrong on our end. We are working to fix the issue. Please try again later.
        </p>
        <a href="<?= App::url('/') ?>" class="btn btn-primary btn-glow">Return Home</a>
    </div>
</section>
