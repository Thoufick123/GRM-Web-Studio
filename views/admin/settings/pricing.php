<?php
use App\Core\App;
use App\Core\Csrf;
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pricing Cards Settings</h5>
    </div>
    <div class="card-body">
        <form action="<?= App::url('/admin/settings/pricing') ?>" method="POST" id="pricingForm">
            <?= Csrf::field() ?>
            <input type="hidden" name="pricing_json" id="pricingJson">
            
            <ul class="nav nav-tabs mb-4" id="pricingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-pane" type="button" role="tab"><i class="fa-solid fa-list me-2"></i>Plans List</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="add-tab" data-bs-toggle="tab" data-bs-target="#add-pane" type="button" role="tab"><i class="fa-solid fa-plus me-2"></i>Add New Plan</button>
                </li>
            </ul>

            <div class="tab-content" id="pricingTabsContent">
                <!-- List Tab -->
                <div class="tab-pane fade show active" id="list-pane" role="tabpanel" tabindex="0">
                    <div id="pricingEditor">
                        <!-- Table rendered by JS -->
                    </div>
                </div>

                <!-- Add New Tab -->
                <div class="tab-pane fade" id="add-pane" role="tabpanel" tabindex="0">
                    <div class="card shadow-sm border">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Plan Title</label>
                                    <input type="text" id="newPlanTitle" class="form-control" placeholder="e.g. Pro">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold">Price</label>
                                    <input type="text" id="newPlanPrice" class="form-control" placeholder="e.g. ₹99">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold">Period</label>
                                    <input type="text" id="newPlanPeriod" class="form-control" placeholder="e.g. /mo">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Description</label>
                                <input type="text" id="newPlanDesc" class="form-control" placeholder="Short description...">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Icon Class (FontAwesome)</label>
                                    <input type="text" id="newPlanIcon" class="form-control" value="fa-solid fa-star">
                                </div>
                                <div class="col-md-3 mb-3 d-flex align-items-center">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="newPlanFeatured">
                                        <label class="form-check-label" for="newPlanFeatured">Featured</label>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold">Ribbon Text</label>
                                    <input type="text" id="newPlanFeaturedTag" class="form-control" placeholder="e.g. Popular" value="Popular">
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">Features</h6>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addNewPlanFeature()"><i class="fa-solid fa-plus me-1"></i> Add Feature</button>
                            </div>
                            
                            <div id="newPlanFeaturesContainer">
                                <!-- Rendered by JS -->
                            </div>
                            
                            <hr class="my-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Button Text</label>
                                    <input type="text" id="newPlanBtnText" class="form-control" value="Get Started">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Button URL</label>
                                    <input type="text" id="newPlanBtnUrl" class="form-control" value="#">
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="button" class="btn btn-primary" onclick="addNewPlanFromForm()"><i class="fa-solid fa-plus me-2"></i> Create Plan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let rawPlans = <?= json_encode($pricing ?? []) ?>;
let plans = Array.isArray(rawPlans) ? rawPlans : (typeof rawPlans === 'object' && rawPlans !== null ? Object.values(rawPlans) : []);
let newPlanFeatures = [];

function renderNewPlanFeatures() {
    const container = document.getElementById('newPlanFeaturesContainer');
    if (!container) return;
    container.innerHTML = '';
    newPlanFeatures.forEach((feat, index) => {
        container.innerHTML += `
            <div class="input-group mb-2">
                <div class="input-group-text bg-white">
                    <input class="form-check-input mt-0" type="checkbox" ${feat.included ? 'checked' : ''} onchange="newPlanFeatures[${index}].included = this.checked">
                </div>
                <input type="text" class="form-control" value="${(feat.text||'').replace(/"/g, '&quot;')}" onchange="newPlanFeatures[${index}].text = this.value">
                <button class="btn btn-outline-danger" type="button" onclick="removeNewPlanFeature(${index})"><i class="fa-solid fa-trash"></i></button>
            </div>
        `;
    });
}

function addNewPlanFeature() {
    newPlanFeatures.push({text: 'New Feature', included: true});
    renderNewPlanFeatures();
}

function removeNewPlanFeature(index) {
    newPlanFeatures.splice(index, 1);
    renderNewPlanFeatures();
}

function renderEditor() {
    const container = document.getElementById('pricingEditor');
    let html = `
    <div class="table-responsive border rounded bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 130px;">ORDER</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600;">PLAN NAME</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600;">PRICE / PERIOD</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 100px;">STATUS</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 100px;">FEATURED</th>
                    <th class="text-uppercase text-secondary border-bottom-0 text-end" style="font-size: 0.75rem; font-weight: 600;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    let modalsHtml = '';
    
    if (plans.length === 0) {
        html += `<tr><td colspan="6" class="text-center text-muted py-4">No pricing plans added yet.</td></tr>`;
    }
    
    plans.forEach((plan, index) => {
        const isFeatured = plan.isFeatured;
        const statusBadge = isFeatured 
            ? `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem; font-weight: 500;">Featured</span>` 
            : `<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem; font-weight: 500;">Standard</span>`;
            
        const isActive = (plan.status !== 'inactive');
        const activeBadge = isActive 
            ? `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem; font-weight: 500;">Active</span>` 
            : `<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem; font-weight: 500;">Inactive</span>`;
            
        let displayPrice = plan.price || 'Free';
        if (/^[0-9]/.test(displayPrice)) displayPrice = '₹' + displayPrice;
        
        html += `
            <tr draggable="true" data-index="${index}" class="pricing-plan-row" style="cursor: grab;">
                <td>
                    <div class="d-flex align-items-center gap-1">
                        <span class="text-muted me-1" title="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></span>
                        <span class="badge bg-light text-dark border me-1" style="min-width: 24px;">${index + 1}</span>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary py-0 px-1" onclick="movePlan(${index}, -1)" ${index === 0 ? 'disabled' : ''} title="Move Up">
                                <i class="fa-solid fa-arrow-up" style="font-size: 0.7rem;"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary py-0 px-1" onclick="movePlan(${index}, 1)" ${index === plans.length - 1 ? 'disabled' : ''} title="Move Down">
                                <i class="fa-solid fa-arrow-down" style="font-size: 0.7rem;"></i>
                            </button>
                        </div>
                    </div>
                </td>
                <td class="fw-medium">
                    <i class="${plan.icon || 'fa-solid fa-star'} me-2 text-primary"></i> ${plan.title || 'Untitled'}
                </td>
                <td class="text-muted">
                    <span class="text-dark fw-bold">${displayPrice}</span>${plan.period || ''}
                </td>
                <td>
                    <div style="cursor: pointer;" onclick="togglePlanStatus(${index})" title="Click to toggle status">${activeBadge}</div>
                </td>
                <td>
                    <div style="cursor: pointer;" onclick="togglePlanFeatured(${index})" title="Click to toggle featured status">${statusBadge}</div>
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#viewPlanModal${index}" title="View Plan">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#editPlanModal${index}" title="Edit Plan">
                        <i class="fa-solid fa-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePlan(${index})" title="Remove Plan">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        
        // Build features html for view and edit modals
        let viewFeaturesHtml = '<ul class="list-unstyled text-start mx-auto" style="max-width: 300px;">';
        let editFeaturesHtml = '';
        if(plan.features && plan.features.length) {
            plan.features.forEach((feat, featIndex) => {
                viewFeaturesHtml += `
                    <li class="mb-2">
                        <i class="fa-solid ${feat.included ? 'fa-check text-success' : 'fa-xmark text-danger'} me-2"></i> 
                        <span class="${feat.included ? '' : 'text-muted text-decoration-line-through'}">${feat.text}</span>
                    </li>`;
                    
                editFeaturesHtml += `
                    <div class="input-group mb-2">
                        <div class="input-group-text bg-white">
                            <input class="form-check-input mt-0" type="checkbox" ${feat.included ? 'checked' : ''} onchange="updateFeature(${index}, ${featIndex}, 'included', this.checked)">
                        </div>
                        <input type="text" class="form-control" value="${(feat.text||'').replace(/"/g, '&quot;')}" onchange="updateFeature(${index}, ${featIndex}, 'text', this.value)">
                        <button class="btn btn-outline-danger" type="button" onclick="removeFeature(${index}, ${featIndex})"><i class="fa-solid fa-trash"></i></button>
                    </div>
                `;
            });
        }
        viewFeaturesHtml += '</ul>';
        
        modalsHtml += `
            <!-- View Modal -->
            <div class="modal fade text-start" id="viewPlanModal${index}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title"><i class="${plan.icon || 'fa-solid fa-star'} me-2 text-primary"></i>Plan Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center p-4">
                            <h4 class="fw-bold mb-1">${plan.title || 'Untitled'}</h4>
                            <p class="text-muted mb-3">${plan.description || ''}</p>
                            <div class="mb-3">
                                ${activeBadge} ${statusBadge}
                            </div>
                            <h2 class="text-primary fw-bold mb-4">${displayPrice}<span class="fs-6 text-muted fw-normal">${plan.period || ''}</span></h2>
                            <div class="bg-light rounded p-3 mb-3 text-center">
                                ${viewFeaturesHtml}
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 justify-content-center">
                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade text-start" id="editPlanModal${index}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title"><i class="fa-solid fa-pencil me-2 text-info"></i>Edit Plan: ${plan.title || 'Untitled'}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Plan Title</label>
                                    <input type="text" class="form-control" value="${(plan.title||'').replace(/"/g, '&quot;')}" onchange="updatePlan(${index}, 'title', this.value)">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold">Price</label>
                                    <input type="text" class="form-control" value="${(plan.price||'').replace(/"/g, '&quot;')}" onchange="updatePlan(${index}, 'price', this.value)">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold">Period</label>
                                    <input type="text" class="form-control" value="${(plan.period||'').replace(/"/g, '&quot;')}" onchange="updatePlan(${index}, 'period', this.value)">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Description</label>
                                <input type="text" class="form-control" value="${(plan.description||'').replace(/"/g, '&quot;')}" onchange="updatePlan(${index}, 'description', this.value)">
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold">Icon Class</label>
                                    <input type="text" class="form-control" value="${(plan.icon||'').replace(/"/g, '&quot;')}" onchange="updatePlan(${index}, 'icon', this.value)">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold">Button Text</label>
                                    <input type="text" class="form-control" value="${(plan.buttonText||'').replace(/"/g, '&quot;')}" onchange="updatePlan(${index}, 'buttonText', this.value)">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold">Ribbon Text (If Featured)</label>
                                    <input type="text" class="form-control" value="${(plan.featuredTag||'Popular').replace(/"/g, '&quot;')}" onchange="updatePlan(${index}, 'featuredTag', this.value)">
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">Features</h6>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addFeature(${index})"><i class="fa-solid fa-plus me-1"></i> Add Feature</button>
                            </div>
                            
                            <div id="featuresContainer${index}">
                                ${editFeaturesHtml}
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Done</button>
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
    attachPlanDragAndDrop();
}

let draggedPlanIndex = null;

function attachPlanDragAndDrop() {
    const rows = document.querySelectorAll('.pricing-plan-row');
    rows.forEach(row => {
        row.addEventListener('dragstart', function(e) {
            draggedPlanIndex = parseInt(this.dataset.index, 10);
            this.style.opacity = '0.5';
            e.dataTransfer.effectAllowed = 'move';
        });
        row.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.classList.add('table-primary');
        });
        row.addEventListener('dragleave', function() {
            this.classList.remove('table-primary');
        });
        row.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('table-primary');
            const targetIndex = parseInt(this.dataset.index, 10);
            if (draggedPlanIndex !== null && draggedPlanIndex !== targetIndex) {
                const [moved] = plans.splice(draggedPlanIndex, 1);
                plans.splice(targetIndex, 0, moved);
                renderEditor();
                autoSavePricing();
            }
        });
        row.addEventListener('dragend', function() {
            this.style.opacity = '';
            draggedPlanIndex = null;
            document.querySelectorAll('.pricing-plan-row').forEach(r => r.classList.remove('table-primary'));
        });
    });
}

function movePlan(index, direction) {
    const newIndex = index + direction;
    if (newIndex < 0 || newIndex >= plans.length) return;
    const [moved] = plans.splice(index, 1);
    plans.splice(newIndex, 0, moved);
    renderEditor();
    autoSavePricing();
}

function updatePlan(index, key, value) {
    plans[index][key] = value;
}

function updateFeature(planIndex, featureIndex, key, value) {
    plans[planIndex].features[featureIndex][key] = value;
}

function addFeature(planIndex) {
    if(!plans[planIndex].features) plans[planIndex].features = [];
    plans[planIndex].features.push({text: 'New Feature', included: true});
    
    // Hide current modal, re-render, then show it again.
    let modalEl = document.getElementById('editPlanModal' + planIndex);
    let bsModal = bootstrap.Modal.getInstance(modalEl);
    if(bsModal) bsModal.hide();
    
    setTimeout(() => {
        renderEditor();
        let newModalEl = document.getElementById('editPlanModal' + planIndex);
        let newBsModal = new bootstrap.Modal(newModalEl);
        newBsModal.show();
    }, 400);
}

function removeFeature(planIndex, featIndex) {
    plans[planIndex].features.splice(featIndex, 1);
    
    let modalEl = document.getElementById('editPlanModal' + planIndex);
    let bsModal = bootstrap.Modal.getInstance(modalEl);
    if(bsModal) bsModal.hide();
    
    setTimeout(() => {
        renderEditor();
        let newModalEl = document.getElementById('editPlanModal' + planIndex);
        let newBsModal = new bootstrap.Modal(newModalEl);
        newBsModal.show();
    }, 400);
}

function addNewPlanFromForm() {
    const title = document.getElementById('newPlanTitle').value;
    const price = document.getElementById('newPlanPrice').value;
    const period = document.getElementById('newPlanPeriod').value;
    const desc = document.getElementById('newPlanDesc').value;
    const icon = document.getElementById('newPlanIcon').value;
    const isFeatured = document.getElementById('newPlanFeatured').checked;
    const featuredTag = document.getElementById('newPlanFeaturedTag').value;
    const btnText = document.getElementById('newPlanBtnText').value;
    const btnUrl = document.getElementById('newPlanBtnUrl').value;
    
    plans.push({
        title: title || 'New Plan',
        price: price || '$0',
        period: period || '/mo',
        description: desc || '',
        icon: icon || 'fa-solid fa-star',
        isFeatured: isFeatured,
        featuredTag: featuredTag || 'Popular',
        status: 'active',
        features: [...newPlanFeatures],
        buttonText: btnText || 'Get Started',
        buttonUrl: btnUrl || '#'
    });
    
    renderEditor();
    
    // Clear form
    document.getElementById('newPlanTitle').value = '';
    document.getElementById('newPlanPrice').value = '';
    document.getElementById('newPlanPeriod').value = '';
    document.getElementById('newPlanDesc').value = '';
    document.getElementById('newPlanIcon').value = 'fa-solid fa-star';
    document.getElementById('newPlanFeatured').checked = false;
    document.getElementById('newPlanFeaturedTag').value = 'Popular';
    document.getElementById('newPlanBtnText').value = 'Get Started';
    document.getElementById('newPlanBtnUrl').value = '#';
    newPlanFeatures = [];
    renderNewPlanFeatures();
    
    // Switch back to List Tab
    const listTab = new bootstrap.Tab(document.getElementById('list-tab'));
    listTab.show();
    
    autoSavePricing();
}

function removePlan(index) {
    if(confirm('Are you sure you want to remove this plan?')) {
        plans.splice(index, 1);
        renderEditor();
        autoSavePricing();
    }
}

function togglePlanFeatured(index) {
    plans[index].isFeatured = !plans[index].isFeatured;
    renderEditor();
    autoSavePricing();
}

function togglePlanStatus(index) {
    plans[index].status = plans[index].status === 'inactive' ? 'active' : 'inactive';
    renderEditor();
    autoSavePricing();
}

// Re-render when modal finishes closing to update the table text safely
document.addEventListener('hidden.bs.modal', function (event) {
    if (event.target.id && event.target.id.startsWith('editPlanModal')) {
        renderEditor();
        autoSavePricing();
    }
});

function autoSavePricing() {
    document.getElementById('pricingJson').value = JSON.stringify(plans);
    const form = document.getElementById('pricingForm');
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data && data.csrfToken) {
            const csrfInput = form.querySelector('input[name="_csrf_token"]');
            if (csrfInput) csrfInput.value = data.csrfToken;
        }
    })
    .catch(err => console.error('Failed to auto-save pricing:', err));
}

// Initial Render
renderEditor();
renderNewPlanFeatures();
</script>
