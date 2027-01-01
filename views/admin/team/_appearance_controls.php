<?php
/**
 * Shared Team Member Appearance, Photo & Settings Controls (Left Column)
 * Expects optional: $member, $globalTeamGap, $globalTeamImgHeight
 */
$m = $member ?? [];
$memberGapVal = isset($m['imageTextGap']) && $m['imageTextGap'] !== null && $m['imageTextGap'] !== '' ? (int)$m['imageTextGap'] : '';
$memberHeightVal = isset($m['imageMaxHeight']) && $m['imageMaxHeight'] !== null && $m['imageMaxHeight'] !== '' ? (int)$m['imageMaxHeight'] : '';
$memberShowStars = !isset($m['showStars']) || $m['showStars'] === true || $m['showStars'] === '1' || $m['showStars'] === 1;
$memberStars = max(1, min(5, (int)($m['starRating'] ?? 5)));
$memberTheme = $m['cardTheme'] ?? 'auto';
$memberColor = (!empty($m['cardColor']) && preg_match('/^#[0-9a-fA-F]{6}$/', $m['cardColor'])) ? $m['cardColor'] : '#f97316';
$memberTextTheme = $m['cardTextTheme'] ?? 'auto';
$memberTextColor = (!empty($m['cardTextColor']) && preg_match('/^#[0-9a-fA-F]{6}$/', $m['cardTextColor'])) ? $m['cardTextColor'] : '#0f172a';
$gGap = (int)($globalTeamGap ?? 35);
$gHeight = (int)($globalTeamImgHeight ?? 250);
?>

<h5 class="mt-4 mb-3 border-bottom pb-2 fw-bold text-dark"><i class="fa-solid fa-palette me-2 text-primary"></i>Card Appearance &amp; Photo</h5>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="active" <?= ($m['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= ($m['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
    <div class="col-md-6">
        <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
        <input type="number" class="form-control" id="sortOrder" name="sortOrder" value="<?= htmlspecialchars((string)($m['sortOrder'] ?? '0')) ?>">
    </div>
</div>

<!-- Person Card Background Color -->
<div class="border p-3 rounded bg-light bg-opacity-50 mb-3">
    <label class="form-label fw-semibold d-block mb-2"><i class="fa-solid fa-fill-drip text-primary me-2"></i>Card Background Color</label>
    <input type="hidden" name="cardTheme" id="cardTheme" value="<?= htmlspecialchars($memberTheme) ?>">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php
            $swatches = [
                'auto'   => ['label' => 'Auto',   'bg' => 'linear-gradient(135deg, #a855f7, #3b82f6, #f97316)'],
                'purple' => ['label' => 'Purple', 'bg' => 'linear-gradient(135deg, #a855f7, #e9d5ff)'],
                'blue'   => ['label' => 'Blue',   'bg' => 'linear-gradient(135deg, #3b82f6, #dbeafe)'],
                'orange' => ['label' => 'Orange', 'bg' => 'linear-gradient(135deg, #f97316, #ffedd5)'],
            ];
            foreach ($swatches as $key => $sw):
                $isSel = ($memberTheme === $key);
        ?>
            <button type="button" class="btn btn-sm border d-flex align-items-center gap-2 card-theme-btn <?= $isSel ? 'btn-primary text-white border-primary' : 'btn-white bg-white text-dark' ?>" data-theme="<?= $key ?>" onclick="selectCardTheme('<?= $key ?>')">
                <span style="width: 16px; height: 16px; border-radius: 50%; display: inline-block; background: <?= $sw['bg'] ?>; border: 1px solid rgba(0,0,0,0.15);"></span>
                <span><?= $sw['label'] ?></span>
            </button>
        <?php endforeach; ?>
        <div class="d-flex align-items-center gap-2 ms-1">
            <button type="button" class="btn btn-sm border d-flex align-items-center gap-2 card-theme-btn <?= $memberTheme === 'custom' ? 'btn-primary text-white border-primary' : 'btn-white bg-white text-dark' ?>" data-theme="custom" onclick="selectCardTheme('custom')">
                <span>Custom</span>
            </button>
            <input type="color" class="form-control form-control-color form-control-sm" id="cardColor" name="cardColor" value="<?= htmlspecialchars($memberColor) ?>" title="Pick custom card color" oninput="selectCardTheme('custom')">
        </div>
    </div>

    <!-- Card Text Color -->
    <div class="border-top pt-3 mt-3">
        <label class="form-label fw-semibold d-block mb-2"><i class="fa-solid fa-font text-primary me-2"></i>Card Text Color</label>
        <input type="hidden" name="cardTextTheme" id="cardTextTheme" value="<?= htmlspecialchars($memberTextTheme) ?>">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-sm border d-flex align-items-center gap-2 card-text-theme-btn <?= $memberTextTheme === 'auto' ? 'btn-primary text-white border-primary' : 'btn-white bg-white text-dark' ?>" data-text-theme="auto" onclick="selectCardTextTheme('auto')">
                <span style="width: 16px; height: 16px; border-radius: 50%; display: inline-block; background: linear-gradient(135deg, #0f172a, #475569); border: 1px solid rgba(0,0,0,0.15);"></span>
                <span>Auto</span>
            </button>
            <div class="d-flex align-items-center gap-2 ms-1">
                <button type="button" class="btn btn-sm border d-flex align-items-center gap-2 card-text-theme-btn <?= $memberTextTheme === 'custom' ? 'btn-primary text-white border-primary' : 'btn-white bg-white text-dark' ?>" data-text-theme="custom" onclick="selectCardTextTheme('custom')">
                    <span>Custom</span>
                </button>
                <input type="color" class="form-control form-control-color form-control-sm" id="cardTextColor" name="cardTextColor" value="<?= htmlspecialchars($memberTextColor) ?>" title="Pick custom text color" oninput="selectCardTextTheme('custom')">
            </div>
        </div>
    </div>
</div>

<!-- Card Layout Override & Star Rating -->
<div class="border p-3 rounded bg-light bg-opacity-50 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-semibold"><i class="fa-solid fa-arrows-up-down me-2 text-primary"></i>Card Layout &amp; Stars</span>
        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="document.getElementById('imageTextGap').value='';document.getElementById('imageTextGapRange').value=GLOBAL_TEAM_GAP;document.getElementById('imageMaxHeight').value='';document.getElementById('imageMaxHeightRange').value=GLOBAL_TEAM_HEIGHT;updateTeamCardPreview();">Use Global</button>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="imageTextGap" class="form-label small fw-semibold">Image-to-Text Gap (px)</label>
            <div class="d-flex align-items-center gap-2">
                <input type="range" class="form-range flex-grow-1" id="imageTextGapRange" min="0" max="120" value="<?= $memberGapVal !== '' ? $memberGapVal : $gGap ?>" oninput="document.getElementById('imageTextGap').value = this.value; updateTeamCardPreview();">
                <input type="number" class="form-control form-control-sm" style="width: 75px;" id="imageTextGap" name="imageTextGap" min="0" max="120" value="<?= htmlspecialchars((string)$memberGapVal) ?>" placeholder="Auto" oninput="if(this.value !== '') document.getElementById('imageTextGapRange').value = this.value; updateTeamCardPreview();">
            </div>
        </div>
        <div class="col-md-6">
            <label for="imageMaxHeight" class="form-label small fw-semibold">Image Max Height (px)</label>
            <div class="d-flex align-items-center gap-2">
                <input type="range" class="form-range flex-grow-1" id="imageMaxHeightRange" min="150" max="350" value="<?= $memberHeightVal !== '' ? $memberHeightVal : $gHeight ?>" oninput="document.getElementById('imageMaxHeight').value = this.value; updateTeamCardPreview();">
                <input type="number" class="form-control form-control-sm" style="width: 75px;" id="imageMaxHeight" name="imageMaxHeight" min="150" max="350" value="<?= htmlspecialchars((string)$memberHeightVal) ?>" placeholder="Auto" oninput="if(this.value !== '') document.getElementById('imageMaxHeightRange').value = this.value; updateTeamCardPreview();">
            </div>
        </div>
        <div class="col-12 pt-2 border-top">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="showStars" name="showStars" value="1" <?= $memberShowStars ? 'checked' : '' ?> onchange="document.getElementById('starRatingWrap').style.display = this.checked ? 'block' : 'none'; updateTeamCardPreview();">
                    <label for="showStars" class="form-check-label small fw-semibold"><i class="fa-solid fa-star text-warning me-1"></i>Show Star Rating</label>
                </div>
                <div id="starRatingWrap" style="min-width: 190px; <?= $memberShowStars ? '' : 'display: none;' ?>">
                    <select class="form-select form-select-sm" id="starRating" name="starRating" onchange="updateTeamCardPreview();">
                        <?php for ($s = 5; $s >= 1; $s--): ?>
                            <option value="<?= $s ?>" <?= $memberStars === $s ? 'selected' : '' ?>><?= str_repeat('★', $s) . str_repeat('☆', 5 - $s) ?> (<?= $s ?> Star<?= $s > 1 ? 's' : '' ?>)</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profile Photo -->
<div class="border p-3 rounded bg-light bg-opacity-50 mb-4">
    <label for="photo" class="form-label fw-semibold"><i class="fa-solid fa-camera me-2 text-primary"></i>Profile Photo</label>
    <div class="mb-2 text-center" id="photo-preview-container" <?= empty($m['photo']['url']) ? 'style="display: none;"' : '' ?>>
        <img id="photo-preview-img" src="<?= htmlspecialchars($m['photo']['url'] ?? '') ?>" class="border p-1 bg-white shadow-sm" style="max-height: 130px; max-width: 100%; object-fit: contain; border-radius: 8px;">
        <?php if (!empty($m['photo']['url'])): ?>
        <div class="mt-2 text-start">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1" onchange="if(this.checked){updateTeamCardPreview('');}else{updateTeamCardPreview(document.getElementById('photo-preview-img').src);}">
                <label class="form-check-label text-danger small fw-semibold" for="remove_photo"><i class="fa-solid fa-trash me-1"></i>Remove current photo</label>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp,image/avif">
    <div class="form-text small text-muted mt-2">
        <i class="fa-solid fa-circle-info me-1 text-info"></i> Any uploaded image format will be automatically converted to <strong>PNG</strong> with AI background removal.
    </div>
</div>
