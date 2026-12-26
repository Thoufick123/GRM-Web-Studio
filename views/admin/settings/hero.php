<?php
use App\Core\App;
use App\Core\Csrf;
?>


        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Hero Section Settings</h5>
            </div>
            <div class="card-body">
                <div id="heroAlert" class="d-none"></div>
                <form action="<?= App::url('/admin/settings/hero') ?>" method="POST" id="heroForm" enctype="multipart/form-data">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="slider_json" id="sliderJson">
                    <input type="hidden" name="mixed_json" id="mixedJson">
                    
                    <div class="mb-4 p-3 bg-light border rounded" id="heroLayoutContainer">
                        <label class="form-label fw-bold text-primary mb-2"><i class="fa-solid fa-layer-group me-2"></i>Hero Layout Style</label>
                        <select name="hero_layout" id="hero_layout" class="form-select border-primary" onchange="toggleLayout()">
                            <option value="normal" <?= ($hero['hero_layout'] ?? 'normal') === 'normal' ? 'selected' : '' ?>>Normal Text</option>
                            <option value="slider" <?= ($hero['hero_layout'] ?? '') === 'slider' ? 'selected' : '' ?>>Slider Carousel</option>
                            <option value="mixed" <?= ($hero['hero_layout'] ?? '') === 'mixed' ? 'selected' : '' ?>>Mixed (Split Screen)</option>
                        </select>
                        <small class="text-muted mt-2 d-block">Changing this layout will instantly update the available configuration fields below.</small>
                    </div>


                    <!-- Normal Layout Fields -->
                    <div id="layout_normal" class="layout-section">
                        <div class="mb-3">
                            <label class="form-label">Eyebrow Text</label>
                            <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($hero['eyebrow'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Main Headline</label>
                            <input type="text" name="headline" class="form-control" value="<?= htmlspecialchars($hero['headline'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subheadline</label>
                            <textarea name="subheadline" class="form-control" rows="2"><?= htmlspecialchars($hero['subheadline'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Slider Layout Fields -->
                    <div id="layout_slider" class="layout-section d-none">
                        <ul class="nav nav-tabs mb-4" id="sliderTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-pane" type="button" role="tab"><i class="fa-solid fa-list me-2"></i>Slides List</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="add-tab" data-bs-toggle="tab" data-bs-target="#add-pane" type="button" role="tab"><i class="fa-solid fa-plus me-2"></i>Add New Slide</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="sliderTabsContent">
                            <!-- List Tab -->
                            <div class="tab-pane fade show active" id="list-pane" role="tabpanel" tabindex="0">
                                <div id="sliderEditor">
                                    <!-- Slides rendered by JS -->
                                </div>
                            </div>
                            
                            <!-- Add New Tab -->
                            <div class="tab-pane fade" id="add-pane" role="tabpanel" tabindex="0">
                                <div class="card shadow-sm border">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label small fw-bold">Headline</label>
                                                <input type="text" class="form-control" id="newSlideHeadline" placeholder="Enter main headline">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label small fw-bold">Subheadline</label>
                                                <textarea class="form-control" id="newSlideSubheadline" rows="2" placeholder="Enter a brief subheadline"></textarea>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label small fw-bold">Image Upload</label>
                                                <input type="file" class="form-control" id="newSlideImage" accept="image/*" onchange="previewNewSlideImage(this)">
                                                <div id="newSlideImagePreview" class="mt-2 d-none">
                                                    <img src="" alt="Preview" class="img-fluid rounded border" style="max-height: 150px; object-fit: cover;">
                                                </div>
                                            </div>
                                            <div class="col-12 text-end">
                                                <button type="button" class="btn btn-primary" onclick="addNewSlideFromForm()">
                                                    <i class="fa-solid fa-plus me-2"></i> Create Slide
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mixed Layout Fields -->
                    <div id="layout_mixed" class="layout-section d-none">
                        <div id="mixedEditor">
                            <!-- Mixed fields rendered by JS -->
                        </div>
                    </div>

                    <div class="text-end mt-4" id="saveChangesContainer">
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
                    </div>
                </form>
            </div>


<script>
let slides = <?= json_encode($hero['slider_data'] ?? []) ?>;
let mixedData = <?= json_encode($hero['mixed_data'] ?? ['headline' => '', 'subheadline' => '', 'image_url' => '']) ?>;

function toggleLayout() {
    const layout = document.getElementById('hero_layout').value;
    document.querySelectorAll('.layout-section').forEach(el => el.classList.add('d-none'));
    document.getElementById('layout_' + layout).classList.remove('d-none');
}

function showHeroAlert(message, type = 'success') {
    const alertBox = document.getElementById('heroAlert');
    if (!alertBox) return;
    alertBox.className = `alert alert-${type} alert-dismissible fade show mb-3`;
    alertBox.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
}

function previewNewSlideImage(input) {
    const wrapper = document.getElementById('newSlideImagePreview');
    const img = wrapper.querySelector('img');
    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        wrapper.classList.remove('d-none');
    } else {
        wrapper.classList.add('d-none');
        img.src = '';
    }
}

function previewSlideImage(index, input) {
    const wrapper = document.getElementById('slidePreview_' + index);
    if (!wrapper) return;
    const img = wrapper.querySelector('img');
    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        wrapper.classList.remove('d-none');
    }
}

function addNewSlideFromForm() {
    const headline = document.getElementById('newSlideHeadline').value.trim();
    const subheadline = document.getElementById('newSlideSubheadline').value.trim();
    const imageInput = document.getElementById('newSlideImage');
    const newIndex = slides.length;
    const extraFiles = {};

    if (imageInput && imageInput.files && imageInput.files[0]) {
        extraFiles['slider_image_' + newIndex] = imageInput.files[0];
    }

    slides.push({ headline: headline, subheadline: subheadline, image_url: '', status: 'active' });
    renderSliderEditor();

    // Clear form
    document.getElementById('newSlideHeadline').value = '';
    document.getElementById('newSlideSubheadline').value = '';
    if (imageInput) {
        imageInput.value = '';
        previewNewSlideImage(imageInput);
    }

    // Switch back to List Tab
    const listTab = new bootstrap.Tab(document.getElementById('list-tab'));
    listTab.show();

    // Auto-save the new slide (including its image if selected)
    autoSaveSlider(extraFiles).then(() => renderSliderEditor());
}

function removeSlide(index) {
    if(confirm('Are you sure you want to remove this slide?')) {
        slides.splice(index, 1);
        renderSliderEditor();
        autoSaveSlider();
    }
}

function renderSliderEditor() {
    const container = document.getElementById('sliderEditor');
    let html = `
    <div class="table-responsive border rounded bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 60px;">PHOTO</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600;">HEADLINE</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600;">SUBHEADLINE</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 100px;">STATUS</th>
                    <th class="text-uppercase text-secondary border-bottom-0 text-end" style="font-size: 0.75rem; font-weight: 600;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    let modalsHtml = '';
    
    if (slides.length === 0) {
        html += `<tr><td colspan="5" class="text-center text-muted py-4">No slides added yet.</td></tr>`;
    }
    
    slides.forEach((slide, index) => {
        const imgDisplay = slide.image_url 
            ? `<img src="${slide.image_url}" alt="Slide" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 1px solid #eee;">` 
            : `<div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted border" style="width: 40px; height: 40px;"><i class="fa-solid fa-image"></i></div>`;
            
        const isActive = slide.status !== 'inactive';
        const statusBadge = isActive 
            ? `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem; font-weight: 500;">Active</span>` 
            : `<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem; font-weight: 500;">Inactive</span>`;
            
        html += `
            <tr>
                <td>${imgDisplay}</td>
                <td class="fw-medium">${slide.headline || 'Untitled Slide'}</td>
                <td class="text-muted text-truncate" style="max-width: 200px;">${slide.subheadline || '-'}</td>
                <td>
                    <div style="cursor: pointer;" onclick="toggleSlideStatus(${index})" title="Click to toggle status">${statusBadge}</div>
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#viewSlideModal${index}" title="View Slide">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#editSlideModal${index}" title="Edit Slide">
                        <i class="fa-solid fa-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeSlide(${index})" title="Remove Slide">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        
        modalsHtml += `
            <!-- View Modal -->
            <div class="modal fade text-start" id="viewSlideModal${index}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title"><i class="fa-solid fa-image me-2 text-primary"></i>View Slide Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center p-4">
                            <div class="mb-4">
                                ${slide.image_url 
                                    ? `<img src="${slide.image_url}" alt="Slide Image" class="img-fluid rounded shadow-sm" style="max-height: 250px; object-fit: cover;">` 
                                    : `<div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border mx-auto" style="width: 100%; height: 200px;"><i class="fa-solid fa-image fa-3x"></i><span class="d-block mt-2">No Image Uploaded</span></div>`}
                            </div>
                            <h4 class="fw-bold mb-2">${slide.headline || 'Untitled Slide'}</h4>
                            <p class="text-muted mb-3">${slide.subheadline || 'No subheadline provided.'}</p>
                            <div>
                                <span class="badge ${isActive ? 'bg-success' : 'bg-secondary'} px-3 py-2 rounded-pill fs-6">${isActive ? 'Active Slide' : 'Inactive Slide'}</span>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 justify-content-center">
                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade text-start" id="editSlideModal${index}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Slide ${index + 1}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Headline</label>
                                <input type="text" id="editSlideHeadline_${index}" class="form-control" value="${(slide.headline || '').replace(/"/g, '&quot;')}" oninput="updateSlide(${index}, 'headline', this.value)">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Subheadline</label>
                                <textarea id="editSlideSubheadline_${index}" class="form-control" rows="2" oninput="updateSlide(${index}, 'subheadline', this.value)">${slide.subheadline || ''}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Image Upload</label>
                                <input type="file" name="slider_image_${index}" id="editSlideImage_${index}" class="form-control" accept="image/*" onchange="previewSlideImage(${index}, this)">
                                <div id="slidePreview_${index}" class="mt-2 ${slide.image_url ? '' : 'd-none'}">
                                    <img src="${slide.image_url || ''}" alt="Preview" class="img-fluid rounded border" style="max-height: 150px; object-fit: cover;">
                                </div>
                                ${slide.image_url ? `<small class="text-muted d-block mt-1">Current Image: <a href="${slide.image_url}" target="_blank">View Image</a></small>` : ''}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="saveSlideFromModal(${index})">Save Slide</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += `
            </tbody>
        </table>
    </div>
    ${modalsHtml}
    `;
    
    container.innerHTML = html;
}

function toggleSlideStatus(index) {
    slides[index].status = slides[index].status === 'inactive' ? 'active' : 'inactive';
    renderSliderEditor();
    autoSaveSlider();
}

function saveSlideFromModal(index) {
    const headlineInput = document.getElementById('editSlideHeadline_' + index);
    const subInput = document.getElementById('editSlideSubheadline_' + index);
    if (headlineInput) slides[index].headline = headlineInput.value.trim();
    if (subInput) slides[index].subheadline = subInput.value.trim();

    const fileInput = document.getElementById('editSlideImage_' + index);
    const extraFiles = {};
    if (fileInput && fileInput.files && fileInput.files[0]) {
        extraFiles['slider_image_' + index] = fileInput.files[0];
    }

    const modalEl = document.getElementById('editSlideModal' + index);
    const modalInstance = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;
    if (modalInstance) modalInstance.hide();

    autoSaveSlider(extraFiles).then(() => {
        renderSliderEditor();
    });
}

function autoSaveSlider(extraFiles = {}) {
    // Populate hidden fields
    document.getElementById('sliderJson').value = JSON.stringify(slides);
    document.getElementById('mixedJson').value = JSON.stringify(mixedData);

    // Perform background save
    const form = document.getElementById('heroForm');
    const formData = new FormData(form);

    Object.keys(extraFiles).forEach(key => {
        formData.set(key, extraFiles[key]);
    });

    return fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    }).then(response => response.json())
      .then(data => {
        if (data && data.slider_data) {
            slides = data.slider_data;
        }
        if (data && data.success) {
            showHeroAlert(data.message || 'Hero settings saved successfully.', 'success');
        } else {
            showHeroAlert((data && data.message) ? data.message : 'Failed to save hero settings.', 'danger');
        }
    }).catch(err => {
        console.error('Failed to auto-save slider:', err);
        showHeroAlert('Failed to save hero settings. Please check your connection and try again.', 'danger');
    });
}

function updateSlide(index, field, value) {
    slides[index][field] = value;
}

function renderMixedEditor() {
    const container = document.getElementById('mixedEditor');
    container.innerHTML = `
        <div class="mb-3">
            <label class="form-label">Mixed Headline</label>
            <input type="text" class="form-control" value="${mixedData.headline || ''}" onchange="mixedData.headline = this.value">
        </div>
        <div class="mb-3">
            <label class="form-label">Mixed Subheadline</label>
            <textarea class="form-control" rows="2" onchange="mixedData.subheadline = this.value">${mixedData.subheadline || ''}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Side Image Upload</label>
            <input type="file" name="mixed_image" class="form-control" accept="image/*">
            ${mixedData.image_url ? `<small class="text-muted d-block mt-1">Current Image: <a href="${mixedData.image_url}" target="_blank">View</a></small>` : ''}
        </div>
    `;
}

document.getElementById('heroForm').addEventListener('submit', function() {
    document.getElementById('sliderJson').value = JSON.stringify(slides);
    document.getElementById('mixedJson').value = JSON.stringify(mixedData);
});

// Keep Hero Layout Style dropdown and Save button always visible
document.addEventListener('DOMContentLoaded', function() {
    const layoutContainer = document.getElementById('heroLayoutContainer');
    const saveContainer = document.getElementById('saveChangesContainer');
    if (layoutContainer) layoutContainer.classList.remove('d-none');
    if (saveContainer) saveContainer.classList.remove('d-none');
});

// Init
toggleLayout();
renderSliderEditor();
renderMixedEditor();
</script>
