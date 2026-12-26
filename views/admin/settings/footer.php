<?php
use App\Core\App;
use App\Core\Csrf;
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h5 class="mb-0 fw-bold"><i class="fa-solid fa-link me-2 text-primary"></i>Footer Quick Links Settings</h5>
            <small class="text-muted">Manage the quick navigation links shown in the website footer</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="form-check form-switch m-0 d-flex align-items-center gap-2">
                <input class="form-check-input" type="checkbox" role="switch" id="quick_links_active" name="quick_links_active" value="1" <?= (!isset($footer['quick_links_active']) || $footer['quick_links_active']) ? 'checked' : '' ?> onchange="onSectionStatusChange(this.checked)" style="width: 2.8em; height: 1.4em; cursor: pointer;">
                <label class="form-check-label fw-bold mb-0" for="quick_links_active" id="quickLinksStatusLabel" style="cursor: pointer;">
                    <?= (!isset($footer['quick_links_active']) || $footer['quick_links_active']) ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Section Active</span>' : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Section Inactive</span>' ?>
                </label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Inactive Section Warning Banner -->
        <div id="sectionInactiveBanner" class="alert alert-warning d-flex align-items-center gap-3 mb-4" role="alert" style="<?= (!isset($footer['quick_links_active']) || $footer['quick_links_active']) ? 'display: none !important;' : '' ?>">
            <i class="fa-solid fa-eye-slash fs-4 text-warning"></i>
            <div>
                <strong>Quick Links Section is Inactive:</strong> The entire Quick Links column is currently hidden on the public website footer. Turn the switch above to <strong>Section Active</strong> to display it.
            </div>
        </div>

        <form action="<?= App::url('/admin/settings/footer') ?>" method="POST" id="footerForm">
            <?= Csrf::field() ?>
            <input type="hidden" name="quick_links_active" id="quickLinksActiveInput" value="<?= (!isset($footer['quick_links_active']) || $footer['quick_links_active']) ? '1' : '0' ?>">
            <input type="hidden" name="footer_json" id="footerJson">
            
            <ul class="nav nav-tabs mb-4" id="footerTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-pane" type="button" role="tab">
                        <i class="fa-solid fa-list me-2"></i>Links List <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill ms-1" id="linksCountBadge">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="add-tab" data-bs-toggle="tab" data-bs-target="#add-pane" type="button" role="tab">
                        <i class="fa-solid fa-plus me-2"></i>Add New Link
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="footerTabsContent">
                <!-- List Tab -->
                <div class="tab-pane fade show active" id="list-pane" role="tabpanel" tabindex="0">
                    <div id="linksEditor">
                        <!-- Table rendered by JS -->
                    </div>
                </div>

                <!-- Add New Tab -->
                <div class="tab-pane fade" id="add-pane" role="tabpanel" tabindex="0">
                    <div class="card shadow-sm border">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-plus-circle text-primary me-2"></i>Add New Quick Link</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Link Title <span class="text-danger">*</span></label>
                                    <input type="text" id="newLinkTitle" class="form-control" placeholder="e.g. Services, About Us, Portfolio">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">URL Path <span class="text-danger">*</span></label>
                                    <input type="text" id="newLinkUrl" class="form-control" placeholder="e.g. /services, /about, https://...">
                                    <div class="form-text">Start with a slash (<code>/</code>) for internal pages, or <code>https://</code> for external links.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold d-block">Status</label>
                                    <div class="form-check form-switch d-flex align-items-center gap-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="newLinkActive" checked style="width: 2.2em; height: 1.15em; cursor: pointer;" onchange="updateNewLinkStatusLabel(this.checked)">
                                        <label class="form-check-label mb-0" for="newLinkActive" id="newLinkActiveLabel">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Active (Visible in Footer)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="button" class="btn btn-primary px-4" onclick="addNewLinkFromForm()"><i class="fa-solid fa-plus me-2"></i> Add Link</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let rawLinks = <?= json_encode($footer_links ?? []) ?>;

// Normalize links so each item has is_active boolean
let links = rawLinks.map(l => ({
    title: l.title || '',
    url: l.url || '',
    is_active: l.is_active === undefined ? true : (l.is_active === true || l.is_active === '1' || l.is_active === 1 || l.is_active === 'true')
}));

function onSectionStatusChange(isActive) {
    const statusInput = document.getElementById('quickLinksActiveInput');
    const statusLabel = document.getElementById('quickLinksStatusLabel');
    const banner = document.getElementById('sectionInactiveBanner');

    statusInput.value = isActive ? '1' : '0';

    if (isActive) {
        statusLabel.innerHTML = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Section Active</span>';
        banner.style.setProperty('display', 'none', 'important');
    } else {
        statusLabel.innerHTML = '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa-solid fa-circle-xmark me-1"></i>Section Inactive</span>';
        banner.style.removeProperty('display');
        banner.style.display = 'flex';
    }

    autoSaveLinks(true, isActive ? 'Quick Links section enabled' : 'Quick Links section disabled');
}

function updateNewLinkStatusLabel(isChecked) {
    const label = document.getElementById('newLinkActiveLabel');
    if (isChecked) {
        label.innerHTML = '<span class="badge bg-success-subtle text-success border border-success-subtle">Active (Visible in Footer)</span>';
    } else {
        label.innerHTML = '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Inactive (Hidden from Footer)</span>';
    }
}

function renderEditor() {
    const container = document.getElementById('linksEditor');
    const countBadge = document.getElementById('linksCountBadge');
    if (countBadge) {
        const activeCount = links.filter(l => l.is_active).length;
        countBadge.textContent = `${activeCount} / ${links.length} Active`;
    }

    let html = `
    <div class="table-responsive border rounded bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 35%;">LINK TITLE</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 35%;">URL PATH</th>
                    <th class="text-uppercase text-secondary border-bottom-0" style="font-size: 0.75rem; font-weight: 600; width: 18%;">STATUS</th>
                    <th class="text-uppercase text-secondary border-bottom-0 text-end" style="font-size: 0.75rem; font-weight: 600; width: 12%;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    let modalsHtml = '';
    
    if (links.length === 0) {
        html += `<tr><td colspan="4" class="text-center text-muted py-5"><i class="fa-solid fa-link-slash fs-2 mb-2 d-block text-secondary opacity-50"></i>No footer links added yet. Click "Add New Link" above to create one.</td></tr>`;
    }
    
    links.forEach((link, index) => {
        const isActive = link.is_active !== false;
        html += `
            <tr class="${isActive ? '' : 'table-light opacity-75'}">
                <td class="fw-semibold">
                    <span class="${isActive ? 'text-dark' : 'text-muted text-decoration-line-through'}">${escapeHtml(link.title || 'Untitled')}</span>
                </td>
                <td>
                    <code class="text-primary bg-light px-2 py-1 rounded" style="font-size: 0.85rem;">${escapeHtml(link.url || '/')}</code>
                </td>
                <td>
                    <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="linkStatusSwitch_${index}" ${isActive ? 'checked' : ''} onchange="toggleLinkStatus(${index}, this.checked)" style="cursor: pointer; width: 2.2em; height: 1.15em;" title="Toggle Active/Inactive">
                        <span class="badge ${isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle'}">
                            ${isActive ? '<i class="fa-solid fa-check me-1"></i>Active' : '<i class="fa-solid fa-xmark me-1"></i>Inactive'}
                        </span>
                    </div>
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editLinkModal${index}" title="Edit Link">
                        <i class="fa-solid fa-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeLink(${index})" title="Remove Link">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        
        modalsHtml += `
            <div class="modal fade text-start" id="editLinkModal${index}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-bold"><i class="fa-solid fa-pencil me-2 text-primary"></i>Edit Quick Link</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Link Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editTitle_${index}" value="${escapeHtml(link.title || '')}" onchange="updateLink(${index}, 'title', this.value)">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">URL Path <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editUrl_${index}" value="${escapeHtml(link.url || '')}" onchange="updateLink(${index}, 'url', this.value)">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold d-block">Status</label>
                                <div class="form-check form-switch d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="editStatus_${index}" ${isActive ? 'checked' : ''} onchange="updateLink(${index}, 'is_active', this.checked)" style="width: 2.2em; height: 1.15em; cursor: pointer;">
                                    <label class="form-check-label mb-0" for="editStatus_${index}" id="editStatusLabel_${index}">
                                        ${isActive ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Active (Visible in Footer)</span>' : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Inactive (Hidden from Footer)</span>'}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal" onclick="onModalSave(${index})"><i class="fa-solid fa-check me-1"></i> Save Changes</button>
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

function escapeHtml(text) {
    if (!text) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function toggleLinkStatus(index, isChecked) {
    if (links[index]) {
        links[index].is_active = isChecked;
        renderEditor();
        autoSaveLinks(true, `Link "${links[index].title}" set to ${isChecked ? 'Active' : 'Inactive'}`);
    }
}

function updateLink(index, key, value) {
    if (links[index]) {
        links[index][key] = value;
        if (key === 'is_active') {
            const label = document.getElementById(`editStatusLabel_${index}`);
            if (label) {
                label.innerHTML = value 
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Active (Visible in Footer)</span>' 
                    : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Inactive (Hidden from Footer)</span>';
            }
        }
    }
}

function onModalSave(index) {
    const titleInput = document.getElementById(`editTitle_${index}`);
    const urlInput = document.getElementById(`editUrl_${index}`);
    const statusInput = document.getElementById(`editStatus_${index}`);
    
    if (titleInput) links[index].title = titleInput.value.trim();
    if (urlInput) links[index].url = urlInput.value.trim();
    if (statusInput) links[index].is_active = statusInput.checked;

    renderEditor();
    autoSaveLinks(true, 'Link updated successfully');
}

function addNewLinkFromForm() {
    const titleInput = document.getElementById('newLinkTitle');
    const urlInput = document.getElementById('newLinkUrl');
    const activeInput = document.getElementById('newLinkActive');
    
    const title = titleInput.value.trim();
    const url = urlInput.value.trim();
    const isActive = activeInput ? activeInput.checked : true;
    
    if(!title || !url) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Information',
                text: 'Please enter both Link Title and URL Path.',
                confirmButtonColor: '#3085d6'
            });
        } else {
            alert('Please fill out both Link Title and URL Path.');
        }
        return;
    }

    links.push({
        title: title,
        url: url,
        is_active: isActive
    });
    
    renderEditor();
    
    titleInput.value = '';
    urlInput.value = '';
    if (activeInput) {
        activeInput.checked = true;
        updateNewLinkStatusLabel(true);
    }
    
    const listTab = new bootstrap.Tab(document.getElementById('list-tab'));
    listTab.show();
    
    autoSaveLinks(true, `Added link "${title}" successfully`);
}

function removeLink(index) {
    const linkTitle = links[index]?.title || 'this link';
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Remove Link?',
            text: `Are you sure you want to remove "${linkTitle}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, remove it'
        }).then((result) => {
            if (result.isConfirmed) {
                links.splice(index, 1);
                renderEditor();
                autoSaveLinks(true, 'Link removed successfully');
            }
        });
    } else {
        if(confirm(`Are you sure you want to remove "${linkTitle}"?`)) {
            links.splice(index, 1);
            renderEditor();
            autoSaveLinks(true, 'Link removed successfully');
        }
    }
}

function autoSaveLinks(showToast = false, toastMessage = 'Footer settings saved') {
    document.getElementById('footerJson').value = JSON.stringify(links);
    const form = document.getElementById('footerForm');
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(response => response.json())
    .then(data => {
        if (showToast && typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: toastMessage
            });
        }
    }).catch(err => {
        console.error('Failed to auto-save footer:', err);
    });
}

// Initial render
renderEditor();
</script>
