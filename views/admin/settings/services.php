<?php
use App\Core\App;
use App\Core\Csrf;

$defaultTrustItems = [
    ['icon' => 'fa-solid fa-shield-check', 'title' => 'Quality Focused',  'desc' => 'We follow best practices to ensure top-notch quality.'],
    ['icon' => 'fa-solid fa-rocket',        'title' => 'Timely Delivery',   'desc' => 'On-time delivery with agile and efficient process.'],
    ['icon' => 'fa-solid fa-headset',       'title' => '24/7 Support',      'desc' => "We're here to support you whenever you need."],
    ['icon' => 'fa-solid fa-user-group',    'title' => 'Client First',      'desc' => 'Your success is our priority and we work like your partner.'],
];

$ss = $servicesSettings ?? [];
$trustItems = !empty($ss['trust_items']) ? $ss['trust_items'] : $defaultTrustItems;
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Services Section Settings</h5>
            <small class="text-muted">Changes reflect on the homepage services area</small>
        </div>
        <div class="form-check form-switch ms-auto">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= (!isset($ss['is_active']) || $ss['is_active'] === '1') ? 'checked' : '' ?> form="servicesForm">
            <label class="form-check-label fw-bold" for="is_active">Active</label>
        </div>
    </div>
    <div class="card-body">
        <form action="<?= App::url('/admin/settings/services') ?>" method="POST" id="servicesForm">
            <?= Csrf::field() ?>

            <ul class="nav nav-tabs mb-4" id="servicesTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="header-tab" data-bs-toggle="tab" data-bs-target="#header-pane" type="button">
                        <i class="fa-solid fa-heading me-2"></i>Section Header
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="trust-tab" data-bs-toggle="tab" data-bs-target="#trust-pane" type="button">
                        <i class="fa-solid fa-star me-2"></i>Trust Strip Items
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="servicesTabsContent">

                <!-- Section Header Tab -->
                <div class="tab-pane fade show active" id="header-pane" role="tabpanel">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Eyebrow Text <small class="text-muted">(small label above title)</small></label>
                            <input type="text" name="section_eyebrow" class="form-control" placeholder="e.g. OUR SERVICES"
                                value="<?= htmlspecialchars($ss['section_eyebrow'] ?? 'OUR SERVICES') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Section Title</label>
                            <input type="text" name="section_title" class="form-control" placeholder="e.g. What we build for modern businesses."
                                value="<?= htmlspecialchars($ss['section_title'] ?? 'What we build for modern businesses.') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Section Subtitle</label>
                            <textarea name="section_subtitle" class="form-control" rows="3" placeholder="Subtitle text below the title"><?= htmlspecialchars($ss['section_subtitle'] ?? 'We deliver end-to-end digital solutions that help your brand grow, scale and lead in the digital world.') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Trust Strip Tab -->
                <div class="tab-pane fade" id="trust-pane" role="tabpanel">
                    <p class="text-muted small mb-3">These 4 items appear in the bottom trust strip of the services section on the homepage.</p>
                    <div id="trustItemsList">
                        <?php foreach ($trustItems as $i => $item): ?>
                        <div class="card border mb-3 trust-item-row">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 fw-bold text-primary">Item <?= $i + 1 ?></h6>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">FontAwesome Icon Class</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="<?= htmlspecialchars($item['icon']) ?> icon-preview-<?= $i ?>"></i></span>
                                            <input type="text" name="trust_icon[]" class="form-control icon-input" data-index="<?= $i ?>"
                                                value="<?= htmlspecialchars($item['icon']) ?>" placeholder="e.g. fa-solid fa-star">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Title</label>
                                        <input type="text" name="trust_title[]" class="form-control"
                                            value="<?= htmlspecialchars($item['title']) ?>" placeholder="e.g. Quality Focused">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Description</label>
                                        <input type="text" name="trust_desc[]" class="form-control"
                                            value="<?= htmlspecialchars($item['desc'] ?? '') ?>" placeholder="Short description...">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Save Services Settings
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Live icon preview when typing icon class
document.querySelectorAll('.icon-input').forEach(function(input) {
    input.addEventListener('input', function() {
        const idx = this.dataset.index;
        const preview = document.querySelector('.icon-preview-' + idx);
        if (preview) {
            preview.className = this.value + ' icon-preview-' + idx;
        }
    });
});
</script>
