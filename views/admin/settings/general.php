<?php
use App\Core\App;
use App\Core\Csrf;
?>


        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">General Settings</h5>
            </div>
            <div class="card-body">
                <form action="<?= App::url('/admin/settings/general') ?>" method="POST" enctype="multipart/form-data">
                    <?= Csrf::field() ?>
                    
                    <ul class="nav nav-tabs mb-4" id="generalSettingsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="company-tab" data-bs-toggle="tab" data-bs-target="#company-pane" type="button" role="tab"><i class="fa-solid fa-building me-2"></i>Company Info</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-pane" type="button" role="tab"><i class="fa-solid fa-address-book me-2"></i>Contact Info</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer-pane" type="button" role="tab"><i class="fa-solid fa-shoe-prints me-2"></i>Footer Settings</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="generalSettingsTabsContent">
                        <!-- Company Info Tab -->
                        <div class="tab-pane fade show active" id="company-pane" role="tabpanel" tabindex="0">
                            <div class="mb-3">
                                <label class="form-label">Site Logo</label>
                                <?php if (!empty($company['logo']['url'])): ?>
                                    <div class="mb-2 image-preview-container">
                                        <img src="<?= htmlspecialchars($company['logo']['url']) ?>" alt="Logo Preview" style="max-height: 80px; object-fit: contain; border-radius: 4px; border: 1px solid #ddd; padding: 5px;">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="company_logo" class="form-control" accept="image/*">
                                <small class="text-muted">Upload a new logo to update the site header, preloader, and admin panel.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($company['name'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tagline</label>
                                <input type="text" name="company_tagline" class="form-control" value="<?= htmlspecialchars($company['tagline'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="company_description" class="form-control" rows="3"><?= htmlspecialchars($company['description'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <!-- Contact Info Tab -->
                        <div class="tab-pane fade" id="contact-pane" role="tabpanel" tabindex="0">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="contact_email" class="form-control" value="<?= htmlspecialchars($contact['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="contact_phone" class="form-control" value="<?= htmlspecialchars($contact['phone'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="contact_address" class="form-control" value="<?= htmlspecialchars($contact['address'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Footer Settings Tab -->
                        <div class="tab-pane fade" id="footer-pane" role="tabpanel" tabindex="0">
                            <div class="mb-3">
                                <label class="form-label">Footer Text</label>
                                <input type="text" name="footer_text" class="form-control" value="<?= htmlspecialchars($footer['text'] ?? '') ?>">
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="showNewsletter" name="footer_showNewsletter" value="1" <?= !empty($footer['showNewsletter']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="showNewsletter">Show Newsletter Signup in Footer</label>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
