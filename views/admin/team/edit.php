<?php
use App\Core\App;
use App\Core\Csrf;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">Edit Team Member</h4>
    <a href="<?= App::url('/admin/team') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="<?= App::url('/admin/team/update/' . $member['_id']) ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($member['name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="role" name="role" value="<?= htmlspecialchars($member['role'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="bio" class="form-label fw-semibold">Bio</label>
                        <textarea class="form-control" id="bio" name="bio" rows="4"><?= htmlspecialchars($member['bio'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="teamRolesDef" class="form-label fw-semibold mb-0">Team Roles Def</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="teamRolesDef_active" name="teamRolesDef_active" value="1" <?= ($member['teamRolesDef_active'] ?? '0') === '1' ? 'checked' : '' ?> style="cursor: pointer;">
                                <label class="form-check-label" for="teamRolesDef_active"><small class="fw-bold <?= ($member['teamRolesDef_active'] ?? '0') === '1' ? 'text-success' : 'text-secondary' ?>">Active</small></label>
                            </div>
                        </div>
                        <input type="text" class="form-control" id="teamRolesDef" name="teamRolesDef" value="<?= htmlspecialchars($member['teamRolesDef'] ?? '') ?>">
                    </div>
                    
                    <h5 class="mt-4 mb-3 border-bottom pb-2 fw-bold text-dark"><i class="fa-solid fa-share-nodes me-2 text-primary"></i>Social Links</h5>
                    
                    <?php 
                        $linkedinActive = isset($member['social']['linkedin_active']) ? $member['social']['linkedin_active'] === '1' : !empty($member['social']['linkedin']);
                        $twitterActive = isset($member['social']['twitter_active']) ? $member['social']['twitter_active'] === '1' : !empty($member['social']['twitter']);
                        $githubActive = isset($member['social']['github_active']) ? $member['social']['github_active'] === '1' : !empty($member['social']['github']);
                    ?>

                    <div class="mb-3 border p-3 rounded bg-light bg-opacity-25">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="linkedin" class="form-label mb-0 fw-semibold"><i class="fa-brands fa-linkedin text-primary me-2"></i>LinkedIn URL</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="linkedin_active" name="linkedin_active" value="1" <?= $linkedinActive ? 'checked' : '' ?> style="cursor: pointer;">
                                <label class="form-check-label" for="linkedin_active"><small>Active</small></label>
                            </div>
                        </div>
                        <input type="url" class="form-control" id="linkedin" name="linkedin" value="<?= htmlspecialchars($member['social']['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/...">
                    </div>
                    
                    <div class="mb-3 border p-3 rounded bg-light bg-opacity-25">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="twitter" class="form-label mb-0 fw-semibold"><i class="fa-brands fa-twitter text-info me-2"></i>Twitter / X URL</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="twitter_active" name="twitter_active" value="1" <?= $twitterActive ? 'checked' : '' ?> style="cursor: pointer;">
                                <label class="form-check-label" for="twitter_active"><small>Active</small></label>
                            </div>
                        </div>
                        <input type="url" class="form-control" id="twitter" name="twitter" value="<?= htmlspecialchars($member['social']['twitter'] ?? '') ?>" placeholder="https://x.com/...">
                    </div>
                    
                    <div class="mb-3 border p-3 rounded bg-light bg-opacity-25">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="github" class="form-label mb-0 fw-semibold"><i class="fa-brands fa-github text-dark me-2"></i>GitHub URL</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="github_active" name="github_active" value="1" <?= $githubActive ? 'checked' : '' ?> style="cursor: pointer;">
                                <label class="form-check-label" for="github_active"><small>Active</small></label>
                            </div>
                        </div>
                        <input type="url" class="form-control" id="github" name="github" value="<?= htmlspecialchars($member['social']['github'] ?? '') ?>" placeholder="https://github.com/...">
                    </div>
                    
                    <h5 class="mt-4 mb-3 border-bottom pb-2 fw-bold text-dark"><i class="fa-solid fa-icons me-2 text-primary"></i>Custom Icons</h5>
                    <div id="custom-icons-container">
                        <?php 
                        $customs = $member['social']['customs'] ?? [];
                        // Backward compatibility for single custom icon
                        if (empty($customs) && (!empty($member['social']['customIcon']) || !empty($member['social']['customUrl']))) {
                            $customs[] = [
                                'icon' => $member['social']['customIcon'] ?? '',
                                'url' => $member['social']['customUrl'] ?? '',
                                'active' => '1'
                            ];
                        }
                        
                        foreach ($customs as $index => $custom): 
                            $isActive = ($custom['active'] ?? '1') === '1' || ($custom['active'] ?? '1') === true;
                            $iconVal = $custom['icon'] ?? '';
                        ?>
                            <div class="custom-icon-row mb-3 border p-3 rounded bg-white shadow-sm position-relative">
                                <button type="button" class="btn btn-sm text-danger position-absolute top-0 end-0 mt-2 me-2 remove-icon-btn" title="Remove Icon" style="background:none;border:none;">
                                    <i class="fa-solid fa-times fs-6"></i>
                                </button>
                                <div class="row align-items-center g-3">
                                    <div class="col-md-5">
                                        <label class="form-label small fw-semibold">Icon (FontAwesome Class)</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light"><i class="<?= htmlspecialchars($iconVal ?: 'fa-solid fa-globe') ?> icon-preview"></i></span>
                                            <input type="text" class="form-control icon-input" name="customIcons[]" value="<?= htmlspecialchars($iconVal) ?>" placeholder="e.g. fa-brands fa-youtube">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label small fw-semibold">URL Path / Link</label>
                                        <input type="url" class="form-control form-control-sm" name="customUrls[]" value="<?= htmlspecialchars($custom['url'] ?? '') ?>" placeholder="https://...">
                                    </div>
                                    <div class="col-md-2 d-flex justify-content-end">
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="customActives[]" value="<?= $isActive ? '1' : '0' ?>">
                                            <input class="form-check-input custom-active-toggle" type="checkbox" <?= $isActive ? 'checked' : '' ?> style="cursor: pointer;">
                                            <label class="form-check-label"><small class="fw-bold <?= $isActive ? 'text-success' : 'text-secondary' ?> status-text"><?= $isActive ? 'Active' : 'Inactive' ?></small></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary mb-3" id="add-custom-icon-btn">
                        <i class="fa-solid fa-plus me-1"></i> Add Custom Icon
                    </button>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light border-0 mb-4 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="fa-solid fa-sliders me-2 text-primary"></i>Settings</h6>
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active" <?= ($member['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= ($member['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="sortOrder" class="form-label fw-semibold">Sort Order</label>
                                <input type="number" class="form-control" id="sortOrder" name="sortOrder" value="<?= htmlspecialchars($member['sortOrder'] ?? '0') ?>">
                            </div>
                        </div>
                    </div>

                    <?php
                        $memberGapVal = isset($member['imageTextGap']) && $member['imageTextGap'] !== null && $member['imageTextGap'] !== '' ? (int)$member['imageTextGap'] : '';
                        $memberHeightVal = isset($member['imageMaxHeight']) && $member['imageMaxHeight'] !== null && $member['imageMaxHeight'] !== '' ? (int)$member['imageMaxHeight'] : '';
                        $memberShowStars = !isset($member['showStars']) || $member['showStars'] === true || $member['showStars'] === '1' || $member['showStars'] === 1;
                        $memberStars = max(1, min(5, (int)($member['starRating'] ?? 5)));
                    ?>
                    <div class="card border mb-4 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0"><i class="fa-solid fa-arrows-up-down me-2 text-primary"></i>Card Layout Override</h6>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="document.getElementById('imageTextGap').value='';document.getElementById('imageTextGapRange').value=GLOBAL_TEAM_GAP;document.getElementById('imageMaxHeight').value='';document.getElementById('imageMaxHeightRange').value=GLOBAL_TEAM_HEIGHT;updateTeamCardPreview();">Use Global</button>
                            </div>
                            <p class="text-muted small mb-3">Leave blank to inherit the global setting from About Page Settings.</p>

                            <div class="mb-3">
                                <label for="imageTextGap" class="form-label small fw-semibold">Image-to-Text Gap (px)</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="range" class="form-range flex-grow-1" id="imageTextGapRange" min="0" max="120" value="<?= $memberGapVal !== '' ? $memberGapVal : (int)($globalTeamGap ?? 35) ?>" oninput="document.getElementById('imageTextGap').value = this.value; updateTeamCardPreview();">
                                    <input type="number" class="form-control form-control-sm" style="width: 75px;" id="imageTextGap" name="imageTextGap" min="0" max="120" value="<?= htmlspecialchars((string)$memberGapVal) ?>" placeholder="Auto" oninput="if(this.value !== '') document.getElementById('imageTextGapRange').value = this.value; updateTeamCardPreview();">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="imageMaxHeight" class="form-label small fw-semibold">Image Max Height (px)</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="range" class="form-range flex-grow-1" id="imageMaxHeightRange" min="150" max="350" value="<?= $memberHeightVal !== '' ? $memberHeightVal : (int)($globalTeamImgHeight ?? 250) ?>" oninput="document.getElementById('imageMaxHeight').value = this.value; updateTeamCardPreview();">
                                    <input type="number" class="form-control form-control-sm" style="width: 75px;" id="imageMaxHeight" name="imageMaxHeight" min="150" max="350" value="<?= htmlspecialchars((string)$memberHeightVal) ?>" placeholder="Auto" oninput="if(this.value !== '') document.getElementById('imageMaxHeightRange').value = this.value; updateTeamCardPreview();">
                                </div>
                            </div>

                            <hr class="my-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="showStars" class="form-label small fw-semibold mb-0"><i class="fa-solid fa-star text-warning me-1"></i>Show Star Rating</label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="showStars" name="showStars" value="1" <?= $memberShowStars ? 'checked' : '' ?> onchange="document.getElementById('starRatingWrap').style.display = this.checked ? 'block' : 'none'; updateTeamCardPreview();">
                                </div>
                            </div>
                            <div id="starRatingWrap" class="mb-2" style="<?= $memberShowStars ? '' : 'display: none;' ?>">
                                <select class="form-select form-select-sm" id="starRating" name="starRating" onchange="updateTeamCardPreview();">
                                    <?php for ($s = 5; $s >= 1; $s--): ?>
                                        <option value="<?= $s ?>" <?= $memberStars === $s ? 'selected' : '' ?>><?= str_repeat('★', $s) . str_repeat('☆', 5 - $s) ?> (<?= $s ?> Star<?= $s > 1 ? 's' : '' ?>)</option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <?php
                                $previewName = $member['name'] ?? 'Team Member';
                                $previewRole = $member['role'] ?? 'Full Stack Developer';
                                $previewBio = $member['bio'] ?? '';
                                $previewPhotoUrl = $member['photo']['url'] ?? '';
                                $previewGap = $memberGapVal !== '' ? $memberGapVal : ($globalTeamGap ?? 35);
                                $previewHeight = $memberHeightVal !== '' ? $memberHeightVal : ($globalTeamImgHeight ?? 250);
                                $previewShowStars = $memberShowStars;
                                $previewStars = $memberStars;
                                include __DIR__ . '/_card_preview.php';
                            ?>
                        </div>
                    </div>
                    
                    <div class="card border mb-3 shadow-sm">
                        <div class="card-body">
                            <label for="photo" class="form-label fw-semibold"><i class="fa-solid fa-camera me-2 text-primary"></i>Profile Photo</label>
                            <div class="mb-2 text-center" id="photo-preview-container" <?= empty($member['photo']['url']) ? 'style="display: none;"' : '' ?>>
                                <img id="photo-preview-img" src="<?= htmlspecialchars($member['photo']['url'] ?? '') ?>" class="border p-1 bg-white shadow-sm" style="max-height: 150px; max-width: 100%; object-fit: contain; border-radius: 8px;">
                                <?php if (!empty($member['photo']['url'])): ?>
                                <div class="mt-2 text-start">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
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
                    </div>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-2">
                <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Update Team Member</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('custom-icons-container');
    const addBtn = document.getElementById('add-custom-icon-btn');
    
    function createIconRow(iconVal = '', urlVal = '', activeVal = '1') {
        const isActive = activeVal === '1' || activeVal === true;
        const row = document.createElement('div');
        row.className = 'custom-icon-row mb-3 border p-3 rounded bg-white shadow-sm position-relative';
        row.innerHTML = `
            <button type="button" class="btn btn-sm text-danger position-absolute top-0 end-0 mt-2 me-2 remove-icon-btn" title="Remove Icon" style="background:none;border:none;">
                <i class="fa-solid fa-times fs-6"></i>
            </button>
            <div class="row align-items-center g-3">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Icon (FontAwesome Class)</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="${iconVal || 'fa-solid fa-globe'} icon-preview"></i></span>
                        <input type="text" class="form-control icon-input" name="customIcons[]" value="${escapeHtml(iconVal)}" placeholder="e.g. fa-brands fa-youtube">
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">URL Path / Link</label>
                    <input type="url" class="form-control form-control-sm" name="customUrls[]" value="${escapeHtml(urlVal)}" placeholder="https://...">
                </div>
                <div class="col-md-2 d-flex justify-content-end">
                    <div class="form-check form-switch mt-3">
                        <input type="hidden" name="customActives[]" value="${isActive ? '1' : '0'}">
                        <input class="form-check-input custom-active-toggle" type="checkbox" ${isActive ? 'checked' : ''} style="cursor: pointer;">
                        <label class="form-check-label"><small class="fw-bold ${isActive ? 'text-success' : 'text-secondary'} status-text">${isActive ? 'Active' : 'Inactive'}</small></label>
                    </div>
                </div>
            </div>
        `;
        
        // Add live icon preview listener
        const iconInput = row.querySelector('.icon-input');
        const iconPreview = row.querySelector('.icon-preview');
        if (iconInput && iconPreview) {
            iconInput.addEventListener('input', function() {
                iconPreview.className = (this.value.trim() || 'fa-solid fa-globe') + ' icon-preview';
            });
        }
        
        return row;
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    // Attach preview listeners to existing icon rows
    if (container) {
        container.querySelectorAll('.custom-icon-row').forEach(row => {
            const iconInput = row.querySelector('.icon-input');
            const iconPreview = row.querySelector('.icon-preview');
            if (iconInput && iconPreview) {
                iconInput.addEventListener('input', function() {
                    iconPreview.className = (this.value.trim() || 'fa-solid fa-globe') + ' icon-preview';
                });
            }
        });
    }

    // Add new row button click
    if (addBtn && container) {
        addBtn.addEventListener('click', function() {
            const newRow = createIconRow('fa-brands fa-youtube', '', '1');
            container.appendChild(newRow);
        });
    }
    
    // Remove row & toggle logic using event delegation
    if (container) {
        container.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-icon-btn');
            if (removeBtn) {
                const row = removeBtn.closest('.custom-icon-row');
                if (row) row.remove();
            }
        });
        
        container.addEventListener('change', function(e) {
            if (e.target.classList.contains('custom-active-toggle')) {
                const hiddenInput = e.target.previousElementSibling;
                const statusText = e.target.parentElement.querySelector('.status-text');
                if (hiddenInput && hiddenInput.type === 'hidden') {
                    hiddenInput.value = e.target.checked ? '1' : '0';
                }
                if (statusText) {
                    statusText.textContent = e.target.checked ? 'Active' : 'Inactive';
                    statusText.className = 'fw-bold status-text ' + (e.target.checked ? 'text-success' : 'text-secondary');
                }
            }
        });
    }
    
    // Photo preview logic
    const photoInput = document.getElementById('photo');
    const photoPreviewImg = document.getElementById('photo-preview-img');
    const photoPreviewContainer = document.getElementById('photo-preview-container');
    const initialPhotoSrc = photoPreviewImg ? photoPreviewImg.src : '';
    
    if (photoInput && photoPreviewImg && photoPreviewContainer) {
        photoInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreviewImg.src = e.target.result;
                    photoPreviewContainer.style.display = 'block';
                    updateTeamCardPreview(e.target.result);
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                if (initialPhotoSrc) {
                    photoPreviewImg.src = initialPhotoSrc;
                    photoPreviewContainer.style.display = 'block';
                    updateTeamCardPreview(initialPhotoSrc);
                } else {
                    photoPreviewContainer.style.display = 'none';
                    photoPreviewImg.src = '';
                    updateTeamCardPreview('');
                }
            }
        });
    }

    ['name', 'role', 'bio'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', () => updateTeamCardPreview());
    });
    updateTeamCardPreview();
});

const GLOBAL_TEAM_GAP = <?= (int)($globalTeamGap ?? 35) ?>;
const GLOBAL_TEAM_HEIGHT = <?= (int)($globalTeamImgHeight ?? 250) ?>;

function updateTeamCardPreview(overridePhotoSrc = null) {
    const gapVal = document.getElementById('imageTextGap')?.value;
    const heightVal = document.getElementById('imageMaxHeight')?.value;
    const gap = (gapVal !== '' && gapVal !== undefined) ? parseInt(gapVal, 10) : GLOBAL_TEAM_GAP;
    const height = (heightVal !== '' && heightVal !== undefined) ? parseInt(heightVal, 10) : GLOBAL_TEAM_HEIGHT;

    const content = document.getElementById('previewCardContent');
    const img = document.getElementById('previewCardImg');
    const placeholder = document.getElementById('previewCardPlaceholder');
    const badge = document.getElementById('previewMetricsBadge');

    if (content) content.style.paddingTop = gap + 'px';
    if (img) img.style.maxHeight = height + 'px';
    if (badge) badge.textContent = `Gap: ${gap}px | Img: ${height}px`;

    const nameEl = document.getElementById('previewCardName');
    const roleEl = document.getElementById('previewCardRole');
    const bioEl = document.getElementById('previewCardBio');
    if (nameEl) nameEl.textContent = document.getElementById('name')?.value || 'Team Member';
    if (roleEl) roleEl.textContent = document.getElementById('role')?.value || 'Full Stack Developer';
    if (bioEl) bioEl.textContent = document.getElementById('bio')?.value || 'Passionate developer focused on building clean and efficient solutions.';

    if (overridePhotoSrc !== null && img && placeholder) {
        if (overridePhotoSrc) {
            img.src = overridePhotoSrc;
            img.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            img.style.display = 'none';
            placeholder.style.display = 'flex';
        }
    }

    const showStars = document.getElementById('showStars')?.checked ?? true;
    const rating = parseInt(document.getElementById('starRating')?.value || '5', 10);
    const starsWrap = document.getElementById('previewCardStars');
    if (starsWrap) {
        starsWrap.style.display = showStars ? 'flex' : 'none';
        starsWrap.querySelectorAll('.preview-star-icon').forEach(star => {
            const val = parseInt(star.dataset.star, 10);
            star.style.color = val <= rating ? '#FF532E' : '#CBD5E1';
        });
    }
}
</script>
