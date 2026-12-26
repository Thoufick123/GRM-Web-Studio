<?php
use App\Core\App;
use App\Core\Csrf;

$defaultStats = [
    ['icon' => 'fa-solid fa-briefcase', 'target' => '5', 'suffix' => '', 'decimals' => '0', 'title' => 'PROJECTS', 'subtitle' => 'Successfully Delivered'],
    ['icon' => 'fa-solid fa-users', 'target' => '5', 'suffix' => '', 'decimals' => '0', 'title' => 'CLIENTS', 'subtitle' => 'Happy & Satisfied'],
    ['icon' => 'fa-regular fa-calendar', 'target' => '1', 'suffix' => '+', 'decimals' => '0', 'title' => 'YEARS', 'subtitle' => 'Of Experience'],
    ['icon' => 'fa-regular fa-star', 'target' => '4.6', 'suffix' => '', 'decimals' => '1', 'title' => 'RATING', 'subtitle' => 'Client Satisfaction'],
];

$statsData = $home['stats'] ?? $defaultStats;
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Success Story Settings</h5>
        <div id="saveIndicator" class="text-success small d-none"><i class="fa-solid fa-check-circle me-1"></i>All changes saved</div>
    </div>
    <div class="card-body">
        <?= Csrf::field() ?>
        
        <ul class="nav nav-tabs mb-4" id="statsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-pane" type="button" role="tab"><i class="fa-solid fa-list me-2"></i>Stats List</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="add-tab" data-bs-toggle="tab" data-bs-target="#add-pane" type="button" role="tab"><i class="fa-solid fa-plus me-2"></i>Add New Stat</button>
            </li>
        </ul>

        <div class="tab-content" id="statsTabsContent">
            <!-- List Tab -->
            <div class="tab-pane fade show active" id="list-pane" role="tabpanel" tabindex="0">
                <div id="statsEditor">
                    <!-- Stats table rendered by JS -->
                </div>
                <div id="modalsContainer">
                    <!-- Modals rendered by JS -->
                </div>
            </div>

            <!-- Add New Tab -->
            <div class="tab-pane fade" id="add-pane" role="tabpanel" tabindex="0">
                <div class="card shadow-sm border">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Title</label>
                                <input type="text" class="form-control" id="newStatTitle" placeholder="e.g. PROJECTS">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Subtitle</label>
                                <input type="text" class="form-control" id="newStatSubtitle" placeholder="e.g. Successfully Delivered">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Target Number</label>
                                <input type="number" step="0.1" class="form-control" id="newStatTarget" placeholder="e.g. 100">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Suffix (e.g. +, k)</label>
                                <input type="text" class="form-control" id="newStatSuffix" placeholder="e.g. +">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Decimals</label>
                                <input type="number" class="form-control" id="newStatDecimals" value="0">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label small fw-bold">FontAwesome Icon Class</label>
                                <input type="text" class="form-control" id="newStatIcon" placeholder="e.g. fa-solid fa-star">
                            </div>
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-primary" onclick="addNewStatFromForm()">
                                    <i class="fa-solid fa-plus me-2"></i> Create Stat Card
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let stats = <?= json_encode($statsData) ?>;

function saveStats(showIndicator = true) {
    if (showIndicator) {
        const indicator = document.getElementById('saveIndicator');
        indicator.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i>Saving...';
        indicator.classList.remove('d-none', 'text-success');
        indicator.classList.add('text-muted');
    }

    const formData = new FormData();
    formData.append('_csrf_token', document.querySelector('input[name="_csrf_token"]').value);
    formData.append('home_stats_json', JSON.stringify(stats));

    fetch('<?= App::url('/admin/settings/home') ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        const indicator = document.getElementById('saveIndicator');
        if(response.ok) {
            if (showIndicator) {
                indicator.innerHTML = '<i class="fa-solid fa-check-circle me-1"></i>Saved';
                indicator.classList.remove('text-muted', 'text-danger');
                indicator.classList.add('text-success');
                setTimeout(() => {
                    indicator.classList.add('d-none');
                }, 2000);
            }
        } else {
            console.error('Save failed with status:', response.status);
            if (showIndicator) {
                indicator.innerHTML = '<i class="fa-solid fa-times-circle me-1"></i>Error saving';
                indicator.classList.remove('text-muted', 'text-success');
                indicator.classList.add('text-danger');
            }
        }
    })
    .catch(error => {
        console.error('Save error:', error);
        if (showIndicator) {
            const indicator = document.getElementById('saveIndicator');
            indicator.innerHTML = '<i class="fa-solid fa-times-circle me-1"></i>Network Error';
            indicator.classList.remove('text-muted', 'text-success');
            indicator.classList.add('text-danger');
        }
    });
}

function renderStats() {
    const container = document.getElementById('statsEditor');
    const modalsContainer = document.getElementById('modalsContainer');
    
    if (!stats || stats.length === 0) {
        container.innerHTML = '<div class="alert alert-info text-center py-4">No stat cards found. Click "Add New Stat" to create one.</div>';
        modalsContainer.innerHTML = '';
        return;
    }

    let tableHtml = `
        <div class="table-responsive border rounded bg-white">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="50" class="text-center"><i class="fa-solid fa-arrows-up-down text-muted"></i></th>
                        <th width="80" class="text-center">Order</th>
                        <th width="80" class="text-center">Icon</th>
                        <th>Title</th>
                        <th>Subtitle</th>
                        <th>Target</th>
                        <th class="text-center">Status</th>
                        <th class="text-end" width="180">Actions</th>
                    </tr>
                </thead>
                <tbody id="statsTableBody">
    `;

    let modalsHtml = '';

    stats.forEach((stat, index) => {
        const isActive = (stat.status !== 'inactive');
        const statusBadge = isActive 
            ? '<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 py-2 px-3 rounded-pill"><i class="fa-solid fa-check-circle me-1"></i>Active</span>' 
            : '<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 py-2 px-3 rounded-pill"><i class="fa-solid fa-minus-circle me-1"></i>Inactive</span>';
            
        tableHtml += `
            <tr draggable="true" 
                ondragstart="handleDragStart(event, ${index})" 
                ondragover="handleDragOver(event)" 
                ondrop="handleDrop(event, ${index})" 
                ondragenter="handleDragEnter(event)" 
                ondragleave="handleDragLeave(event)"
                style="cursor: grab;"
                class="draggable-row">
                <td class="text-center text-muted" style="cursor: grab;"><i class="fa-solid fa-grip-vertical"></i></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="moveStat(${index}, -1)" ${index === 0 ? 'disabled' : ''} title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="btn btn-outline-secondary" onclick="moveStat(${index}, 1)" ${index === stats.length - 1 ? 'disabled' : ''} title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                    </div>
                </td>
                <td class="text-center fs-4 text-primary"><i class="${escapeHtml(stat.icon || '')}"></i></td>
                <td class="fw-bold">${escapeHtml(stat.title || 'Untitled')}</td>
                <td class="text-muted small">${escapeHtml(stat.subtitle || '')}</td>
                <td>${escapeHtml(stat.target || '0')}${escapeHtml(stat.suffix || '')}</td>
                <td class="text-center">
                    <div style="cursor: pointer;" onclick="toggleStatStatus(${index})" title="Click to toggle status">${statusBadge}</div>
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#editStatModal${index}" title="Edit Stat">
                        <i class="fa-solid fa-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeStat(${index})" title="Remove Stat">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

        modalsHtml += `
            <!-- Edit Modal -->
            <div class="modal fade text-start" id="editStatModal${index}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Stat Card</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Title</label>
                                    <input type="text" class="form-control" value="${escapeHtml(stat.title || '')}" onchange="updateStat(${index}, 'title', this.value)">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Subtitle</label>
                                    <input type="text" class="form-control" value="${escapeHtml(stat.subtitle || '')}" onchange="updateStat(${index}, 'subtitle', this.value)">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Target Number</label>
                                    <input type="number" step="0.1" class="form-control" value="${escapeHtml(stat.target || '0')}" onchange="updateStat(${index}, 'target', this.value)">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Suffix</label>
                                    <input type="text" class="form-control" value="${escapeHtml(stat.suffix || '')}" onchange="updateStat(${index}, 'suffix', this.value)">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Decimals</label>
                                    <input type="number" class="form-control" value="${escapeHtml(stat.decimals || '0')}" onchange="updateStat(${index}, 'decimals', this.value)">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">FontAwesome Icon Class</label>
                                    <input type="text" class="form-control" value="${escapeHtml(stat.icon || '')}" onchange="updateStat(${index}, 'icon', this.value)">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="renderStats(); saveStats();">Done</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    tableHtml += `
                </tbody>
            </table>
        </div>
    `;

    container.innerHTML = tableHtml;
    modalsContainer.innerHTML = modalsHtml;
}

function toggleStatStatus(index) {
    if (stats[index].status === 'inactive') {
        stats[index].status = 'active';
    } else {
        stats[index].status = 'inactive';
    }
    renderStats();
    saveStats();
}

function updateStat(index, field, value) {
    stats[index][field] = value;
}

function addNewStatFromForm() {
    const title = document.getElementById('newStatTitle').value;
    const subtitle = document.getElementById('newStatSubtitle').value;
    const target = document.getElementById('newStatTarget').value;
    const suffix = document.getElementById('newStatSuffix').value;
    const decimals = document.getElementById('newStatDecimals').value;
    const icon = document.getElementById('newStatIcon').value;
    
    stats.push({
        title: title || 'NEW STAT',
        subtitle: subtitle || '',
        target: target || '0',
        suffix: suffix || '',
        decimals: decimals || '0',
        icon: icon || 'fa-solid fa-star',
        status: 'active'
    });
    
    renderStats();
    saveStats();
    
    // Clear form
    document.getElementById('newStatTitle').value = '';
    document.getElementById('newStatSubtitle').value = '';
    document.getElementById('newStatTarget').value = '';
    document.getElementById('newStatSuffix').value = '';
    document.getElementById('newStatDecimals').value = '0';
    document.getElementById('newStatIcon').value = '';
    
    // Switch to list tab
    const triggerEl = document.querySelector('#list-tab');
    if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
        bootstrap.Tab.getInstance(triggerEl)?.show() || new bootstrap.Tab(triggerEl).show();
    }
}

function removeStat(index) {
    if (confirm('Are you sure you want to remove this stat card?')) {
        stats.splice(index, 1);
        renderStats();
        saveStats();
        // Remove modal backdrop if it lingers due to quick deletion
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style = '';
    }
}

function moveStat(index, direction) {
    const newIndex = index + direction;
    if (newIndex >= 0 && newIndex < stats.length) {
        const temp = stats[index];
        stats[index] = stats[newIndex];
        stats[newIndex] = temp;
        renderStats();
        saveStats();
    }
}

function escapeHtml(unsafe) {
    return (unsafe || '').toString()
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/"/g, "&quot;")
         .replace(/'/g, "&#039;");
}

// Drag and Drop Logic
let dragStartIndex = null;

function handleDragStart(e, index) {
    dragStartIndex = index;
    e.dataTransfer.effectAllowed = 'move';
    e.target.style.opacity = '0.4';
}

function handleDragOver(e) {
    e.preventDefault(); // Necessary to allow dropping
    e.dataTransfer.dropEffect = 'move';
    return false;
}

function handleDragEnter(e) {
    e.preventDefault();
    const tr = e.target.closest('tr');
    if(tr) tr.classList.add('table-active');
}

function handleDragLeave(e) {
    const tr = e.target.closest('tr');
    if(tr) tr.classList.remove('table-active');
}

function handleDrop(e, index) {
    e.stopPropagation();
    const tr = e.target.closest('tr');
    if(tr) tr.classList.remove('table-active');
    
    const dragEndIndex = index;
    
    if (dragStartIndex !== null && dragStartIndex !== dragEndIndex) {
        // Swap or move in array
        const draggedItem = stats.splice(dragStartIndex, 1)[0];
        stats.splice(dragEndIndex, 0, draggedItem);
        
        renderStats();
        saveStats();
    }
    return false;
}

document.addEventListener('dragend', function(e) {
    if(e.target && e.target.style) e.target.style.opacity = '1';
});

document.addEventListener('DOMContentLoaded', function() {
    renderStats();
});
</script>
