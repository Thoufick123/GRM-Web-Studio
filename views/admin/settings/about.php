<?php
use App\Core\App;
use App\Core\Csrf;
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-address-card text-primary me-2"></i>About Page Settings</h5>
        <span class="badge bg-light text-dark border"><i class="fa-solid fa-toggle-on text-success me-1"></i> Field-level visibility controls</span>
    </div>
    <div class="card-body">
        <form action="<?= App::url('/admin/settings/about') ?>" method="POST" id="aboutForm" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            
            <ul class="nav nav-tabs mb-4" id="aboutTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-pane" type="button"><i class="fa-solid fa-circle-info me-2"></i>General Info</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="values-tab" data-bs-toggle="tab" data-bs-target="#values-pane" type="button"><i class="fa-solid fa-star me-2"></i>Core Values</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="why-tab" data-bs-toggle="tab" data-bs-target="#why-pane" type="button"><i class="fa-solid fa-thumbs-up me-2"></i>Why Choose Us</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="founder-tab" data-bs-toggle="tab" data-bs-target="#founder-pane" type="button"><i class="fa-solid fa-user-tie me-2"></i>Founder Section</button>
                </li>
            </ul>

            <div class="tab-content" id="aboutTabsContent">
                <!-- General Pane -->
                <div class="tab-pane fade show active" id="general-pane">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-light p-3 rounded">
                        <div>
                            <h6 class="mb-0 fw-bold text-primary">General Info Section</h6>
                            <small class="text-muted">Toggle the entire section or customize individual fields below</small>
                        </div>
                        <div class="form-check form-switch fs-5 mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="general_active" id="general_active" value="1" <?= (!isset($about['general_active']) || $about['general_active']) ? 'checked' : '' ?>>
                            <label class="form-check-label fs-6 fw-bold" for="general_active">Section Active</label>
                        </div>
                    </div>
                    
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0"><i class="fa-solid fa-book-open text-primary me-2"></i>Our Story</label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="story_active" id="story_active" value="1" <?= (!isset($about['story_active']) || $about['story_active']) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="story_active">Show on Page</label>
                                </div>
                            </div>
                            <textarea name="story" class="form-control" rows="4" placeholder="Explain why GRM was started, what problem you solve..."><?= htmlspecialchars($about['story'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0"><i class="fa-solid fa-bullseye text-primary me-2"></i>Mission</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="mission_active" id="mission_active" value="1" <?= (!isset($about['mission_active']) || $about['mission_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="mission_active">Show on Page</label>
                                        </div>
                                    </div>
                                    <textarea name="mission" class="form-control" rows="3" placeholder="What are you trying to achieve?"><?= htmlspecialchars($about['mission'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0"><i class="fa-solid fa-eye text-primary me-2"></i>Vision</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="vision_active" id="vision_active" value="1" <?= (!isset($about['vision_active']) || $about['vision_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="vision_active">Show on Page</label>
                                        </div>
                                    </div>
                                    <textarea name="vision" class="form-control" rows="3" placeholder="Where does GRM want to go?"><?= htmlspecialchars($about['vision'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0"><i class="fa-solid fa-image text-primary me-2"></i>About Section Image</label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="about_image_active" id="about_image_active" value="1" <?= (!isset($about['about_image_active']) || $about['about_image_active']) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="about_image_active">Show Image</label>
                                </div>
                            </div>
                            <input type="file" name="about_image_file" class="form-control" accept="image/*">
                            <?php if (!empty($about['image']['url'])): ?>
                                <div class="mt-2">
                                    <small class="text-muted d-block mb-1">Current Image:</small>
                                    <img src="<?= htmlspecialchars($about['image']['url']) ?>" alt="About Image" class="img-thumbnail" style="max-height: 120px;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Creative Team Card Layout Settings -->
                    <?php
                        $teamGap = (int)($about['team_image_text_gap'] ?? 35);
                        $teamImgHeight = (int)($about['team_image_max_height'] ?? 250);
                    ?>
                    <div class="card border mt-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <label class="form-label fw-bold mb-0"><i class="fa-solid fa-users-viewfinder text-primary me-2"></i>Creative Team Card Layout (Global)</label>
                                    <small class="text-muted d-block">Adjust the spacing between the team member image and name, plus max image height. Individual members can override these in Team Edit.</small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="resetTeamLayoutBtn">
                                    <i class="fa-solid fa-rotate-left me-1"></i> Reset Defaults
                                </button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="team_image_text_gap" class="form-label small fw-semibold">Image-to-Text Gap (px)</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="range" class="form-range flex-grow-1" id="team_image_text_gap_range" min="0" max="120" value="<?= $teamGap ?>" oninput="document.getElementById('team_image_text_gap').value = this.value; updateGlobalTeamPreview();">
                                        <div class="input-group" style="width: 110px;">
                                            <input type="number" class="form-control form-control-sm" id="team_image_text_gap" name="team_image_text_gap" min="0" max="120" value="<?= $teamGap ?>" oninput="document.getElementById('team_image_text_gap_range').value = this.value || 0; updateGlobalTeamPreview();">
                                            <span class="input-group-text input-group-text-sm">px</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="team_image_max_height" class="form-label small fw-semibold">Image Max Height (px)</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="range" class="form-range flex-grow-1" id="team_image_max_height_range" min="150" max="350" value="<?= $teamImgHeight ?>" oninput="document.getElementById('team_image_max_height').value = this.value; updateGlobalTeamPreview();">
                                        <div class="input-group" style="width: 110px;">
                                            <input type="number" class="form-control form-control-sm" id="team_image_max_height" name="team_image_max_height" min="150" max="350" value="<?= $teamImgHeight ?>" oninput="document.getElementById('team_image_max_height_range').value = this.value || 150; updateGlobalTeamPreview();">
                                            <span class="input-group-text input-group-text-sm">px</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                $previewGap = $teamGap;
                                $previewHeight = $teamImgHeight;
                                include __DIR__ . '/../team/_card_preview.php';
                            ?>
                        </div>
                    </div>
                    <script>
                    function updateGlobalTeamPreview() {
                        const gap = parseInt(document.getElementById('team_image_text_gap')?.value || '35', 10);
                        const height = parseInt(document.getElementById('team_image_max_height')?.value || '250', 10);
                        const content = document.getElementById('previewCardContent');
                        const img = document.getElementById('previewCardImg');
                        const badge = document.getElementById('previewMetricsBadge');
                        if (content) content.style.paddingTop = gap + 'px';
                        if (img) img.style.maxHeight = height + 'px';
                        if (badge) badge.textContent = `Gap: ${gap}px | Img: ${height}px`;
                    }
                    document.getElementById('resetTeamLayoutBtn')?.addEventListener('click', function() {
                        document.getElementById('team_image_text_gap').value = 35;
                        document.getElementById('team_image_text_gap_range').value = 35;
                        document.getElementById('team_image_max_height').value = 250;
                        document.getElementById('team_image_max_height_range').value = 250;
                        updateGlobalTeamPreview();
                    });
                    </script>
                </div>
                
                <!-- Core Values Pane -->
                <div class="tab-pane fade" id="values-pane">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom bg-light p-3 rounded">
                        <div class="d-flex align-items-center gap-4">
                            <div>
                                <h6 class="mb-0 fw-bold text-primary">Core Values Section</h6>
                                <small class="text-muted">Manage core values shown on the About page</small>
                            </div>
                            <div class="form-check form-switch fs-5 mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" name="values_active" id="values_active" value="1" <?= (!isset($about['values_active']) || $about['values_active']) ? 'checked' : '' ?>>
                                <label class="form-check-label fs-6 fw-bold" for="values_active">Section Active</label>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addValueModal"><i class="fa-solid fa-plus me-1"></i> Add Value</button>
                    </div>
                    <div id="valuesTableContainer"></div>
                </div>

                <!-- Why Choose Us Pane -->
                <div class="tab-pane fade" id="why-pane">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom bg-light p-3 rounded">
                        <div class="d-flex align-items-center gap-4">
                            <div>
                                <h6 class="mb-0 fw-bold text-primary">Why Choose Us Section</h6>
                                <small class="text-muted">Highlight key reasons to work with your agency</small>
                            </div>
                            <div class="form-check form-switch fs-5 mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" name="why_active" id="why_active" value="1" <?= (!isset($about['why_active']) || $about['why_active']) ? 'checked' : '' ?>>
                                <label class="form-check-label fs-6 fw-bold" for="why_active">Section Active</label>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addWhyModal"><i class="fa-solid fa-plus me-1"></i> Add Reason</button>
                    </div>
                    <div id="whyTableContainer"></div>
                </div>

                <!-- Founder Section Pane -->
                <div class="tab-pane fade" id="founder-pane">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-light p-3 rounded">
                        <div>
                            <h6 class="mb-0 fw-bold text-primary">Founder Section Settings</h6>
                            <small class="text-muted">Control all founder elements with individual on/off switches</small>
                        </div>
                        <div class="form-check form-switch fs-5 mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="founder_active" id="founder_active" value="1" <?= (!isset($about['founder_active']) || $about['founder_active']) ? 'checked' : '' ?>>
                            <label class="form-check-label fs-6 fw-bold" for="founder_active">Entire Section Active</label>
                        </div>
                    </div>

                    <?php 
                        $f = $about['founder'] ?? [];
                    ?>

                    <div class="row">
                        <!-- Eyebrow Field -->
                        <div class="col-md-6 mb-3">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">Eyebrow Text</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_eyebrow_active" id="founder_eyebrow_active" value="1" <?= (!isset($f['eyebrow_active']) || $f['eyebrow_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_eyebrow_active">Show</label>
                                        </div>
                                    </div>
                                    <input type="text" name="founder_eyebrow" class="form-control" placeholder="e.g. MEET THE FOUNDER" value="<?= htmlspecialchars($f['eyebrow'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Image Field -->
                        <div class="col-md-6 mb-3">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">Founder 3D Image</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_image_active" id="founder_image_active" value="1" <?= (!isset($f['image_active']) || $f['image_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_image_active">Show</label>
                                        </div>
                                    </div>
                                    <input type="file" name="founder_image_file" class="form-control" accept="image/*">
                                    <?php if (!empty($f['image']['url'])): ?>
                                        <div class="mt-2">
                                            <small class="text-muted d-block mb-1">Current Image:</small>
                                            <img src="<?= htmlspecialchars($f['image']['url']) ?>" alt="Founder Image" class="img-thumbnail" style="max-height: 100px;">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Title & Highlight -->
                        <div class="col-md-12 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">Headline / Title</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_title_active" id="founder_title_active" value="1" <?= (!isset($f['title_active']) || $f['title_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_title_active">Show</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7 mb-2 mb-md-0">
                                            <input type="text" name="founder_title" class="form-control" placeholder="e.g. Building digital experiences that makes under Impact" value="<?= htmlspecialchars($f['title'] ?? '') ?>">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="founder_highlight" class="form-control" placeholder="Highlighted Word (e.g. Impact)" value="<?= htmlspecialchars($f['highlight'] ?? '') ?>">
                                            <small class="text-muted">This word gets styled with a purple gradient on the page.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">Description</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_description_active" id="founder_description_active" value="1" <?= (!isset($f['description_active']) || $f['description_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_description_active">Show</label>
                                        </div>
                                    </div>
                                    <textarea name="founder_description" class="form-control" rows="3" placeholder="I founded GRM Web Studio with a simple vision..."><?= htmlspecialchars($f['description'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Quote -->
                        <div class="col-md-12 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0"><i class="fa-solid fa-quote-left text-primary me-2"></i>Quote Box</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_quote_active" id="founder_quote_active" value="1" <?= (!isset($f['quote_active']) || $f['quote_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_quote_active">Show</label>
                                        </div>
                                    </div>
                                    <textarea name="founder_quote" class="form-control" rows="2" placeholder="What started as a dream became a purpose to create."><?= htmlspecialchars($f['quote'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Founder Name & Role (Card Badge) -->
                        <div class="col-md-12 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0"><i class="fa-solid fa-id-badge text-primary me-2"></i>Founder Name Badge (Bottom Card)</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_name_active" id="founder_name_active" value="1" <?= (!isset($f['name_active']) || $f['name_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_name_active">Show</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <label class="small text-muted mb-1">Founder Name</label>
                                            <input type="text" name="founder_name" class="form-control" placeholder="e.g. Pugalenthi" value="<?= htmlspecialchars($f['name'] ?? '') ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small text-muted mb-1">Founder Role</label>
                                            <input type="text" name="founder_role" class="form-control" placeholder="e.g. Founder" value="<?= htmlspecialchars($f['role'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Text -->
                        <div class="col-md-5 mb-3">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">CTA Text</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_cta_active" id="founder_cta_active" value="1" <?= (!isset($f['cta_active']) || $f['cta_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_cta_active">Show</label>
                                        </div>
                                    </div>
                                    <input type="text" name="founder_cta_text" class="form-control" placeholder="e.g. Let's building something unique" value="<?= htmlspecialchars($f['cta_text'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Action Button & URL -->
                        <div class="col-md-7 mb-3">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0"><i class="fa-solid fa-arrow-up-right-from-square text-primary me-2"></i>Action Button & URL</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="founder_btn_active" id="founder_btn_active" value="1" <?= (!isset($f['btn_active']) || $f['btn_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="founder_btn_active">Show</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <label class="small text-muted mb-1">Button Text</label>
                                            <input type="text" name="founder_btn_text" class="form-control" placeholder="e.g. Let's work Together" value="<?= htmlspecialchars($f['btn_text'] ?? '') ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small text-muted mb-1">Button URL</label>
                                            <input type="text" name="founder_btn_url" class="form-control" placeholder="e.g. /contact or https://..." value="<?= htmlspecialchars($f['btn_url'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div id="hiddenInputsContainer"></div>

            <div class="text-end mt-4 border-top pt-4">
                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold"><i class="fa-solid fa-floppy-disk me-2"></i> Save All About Settings</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Value Modal -->
<div class="modal fade" id="addValueModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">Add New Core Value</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" id="newValueTitle" class="form-control" placeholder="e.g. Innovation">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea id="newValueDesc" class="form-control" rows="3" placeholder="Short description"></textarea>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addNewValue()"><i class="fa-solid fa-plus me-1"></i> Add Value</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Why Modal -->
<div class="modal fade" id="addWhyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">Add New Reason</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" id="newWhyTitle" class="form-control" placeholder="e.g. 24/7 Support">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea id="newWhyDesc" class="form-control" rows="3" placeholder="Short description"></textarea>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addNewWhy()"><i class="fa-solid fa-plus me-1"></i> Add Reason</button>
            </div>
        </div>
    </div>
</div>

<script>
let values = <?= json_encode($about['values'] ?? []) ?>;
let whyChooseUs = <?= json_encode($about['whyChooseUs'] ?? []) ?>;

function renderTables() {
    // --- Render Values Table ---
    let vHtml = `
    <div class="table-responsive border rounded bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 30%;">TITLE</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600;">DESCRIPTION</th>
                    <th class="text-uppercase text-secondary border-bottom-0 text-end" style="font-size: 0.75rem; font-weight: 600;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
    `;
    let vModals = '';
    
    if(values.length === 0) {
        vHtml += `<tr><td colspan="3" class="text-center text-muted py-4">No core values added yet.</td></tr>`;
    }
    
    values.forEach((val, i) => {
        vHtml += `
            <tr>
                <td class="fw-bold text-dark">${val.title || 'Untitled'}</td>
                <td class="text-muted small">${val.description || ''}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#editValueModal${i}" title="Edit"><i class="fa-solid fa-pencil"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeValue(${i})" title="Delete"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>
        `;
        
        vModals += `
            <div class="modal fade" id="editValueModal${i}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title">Edit Core Value</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Title</label>
                                <input type="text" class="form-control" value="${(val.title||'').replace(/"/g, '&quot;')}" onchange="values[${i}].title = this.value">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea class="form-control" rows="3" onchange="values[${i}].description = this.value">${val.description || ''}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0">
                            <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Done</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    vHtml += `</tbody></table></div>${vModals}`;
    document.getElementById('valuesTableContainer').innerHTML = vHtml;
    
    
    // --- Render Why Choose Us Table ---
    let wHtml = `
    <div class="table-responsive border rounded bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 30%;">TITLE</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600;">DESCRIPTION</th>
                    <th class="text-uppercase text-secondary border-bottom-0 text-end" style="font-size: 0.75rem; font-weight: 600;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
    `;
    let wModals = '';
    
    if(whyChooseUs.length === 0) {
        wHtml += `<tr><td colspan="3" class="text-center text-muted py-4">No reasons added yet.</td></tr>`;
    }
    
    whyChooseUs.forEach((why, i) => {
        wHtml += `
            <tr>
                <td class="fw-bold text-dark">${why.title || 'Untitled'}</td>
                <td class="text-muted small">${why.description || ''}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#editWhyModal${i}" title="Edit"><i class="fa-solid fa-pencil"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeWhy(${i})" title="Delete"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>
        `;
        
        wModals += `
            <div class="modal fade" id="editWhyModal${i}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title">Edit Reason</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Title</label>
                                <input type="text" class="form-control" value="${(why.title||'').replace(/"/g, '&quot;')}" onchange="whyChooseUs[${i}].title = this.value">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea class="form-control" rows="3" onchange="whyChooseUs[${i}].description = this.value">${why.description || ''}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0">
                            <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Done</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    wHtml += `</tbody></table></div>${wModals}`;
    document.getElementById('whyTableContainer').innerHTML = wHtml;
}

function addNewValue() {
    values.push({
        title: document.getElementById('newValueTitle').value || 'New Value',
        description: document.getElementById('newValueDesc').value || ''
    });
    renderTables();
    document.getElementById('newValueTitle').value = '';
    document.getElementById('newValueDesc').value = '';
    bootstrap.Modal.getInstance(document.getElementById('addValueModal')).hide();
}

function removeValue(index) {
    if(confirm('Remove this core value?')) {
        values.splice(index, 1);
        renderTables();
    }
}

function addNewWhy() {
    whyChooseUs.push({
        title: document.getElementById('newWhyTitle').value || 'New Reason',
        description: document.getElementById('newWhyDesc').value || ''
    });
    renderTables();
    document.getElementById('newWhyTitle').value = '';
    document.getElementById('newWhyDesc').value = '';
    bootstrap.Modal.getInstance(document.getElementById('addWhyModal')).hide();
}

function removeWhy(index) {
    if(confirm('Remove this reason?')) {
        whyChooseUs.splice(index, 1);
        renderTables();
    }
}

// Re-render safely after edit modal closes to refresh table view
document.addEventListener('hidden.bs.modal', function (event) {
    if (event.target.id && (event.target.id.startsWith('editValueModal') || event.target.id.startsWith('editWhyModal'))) {
        renderTables();
    }
});

document.getElementById('aboutForm').addEventListener('submit', function(e) {
    const hiddenContainer = document.getElementById('hiddenInputsContainer');
    hiddenContainer.innerHTML = '';
    
    values.forEach(val => {
        hiddenContainer.innerHTML += `<input type="hidden" name="valueTitles[]" value="${(val.title||'').replace(/"/g, '&quot;')}">`;
        hiddenContainer.innerHTML += `<input type="hidden" name="valueDescriptions[]" value="${(val.description||'').replace(/"/g, '&quot;')}">`;
    });
    
    whyChooseUs.forEach(why => {
        hiddenContainer.innerHTML += `<input type="hidden" name="whyTitles[]" value="${(why.title||'').replace(/"/g, '&quot;')}">`;
        hiddenContainer.innerHTML += `<input type="hidden" name="whyDescriptions[]" value="${(why.description||'').replace(/"/g, '&quot;')}">`;
    });
});

renderTables();
</script>
