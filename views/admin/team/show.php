<?php
use App\Core\App;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="m-0 fw-bold">View Team Member</h4>
    <a href="<?= App::url('/admin/team') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-4">
                <?php if (!empty($member['photo']['url'])): ?>
                    <img src="<?= htmlspecialchars($member['photo']['url']) ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="rounded-circle border mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-light rounded-circle border d-flex align-items-center justify-content-center text-secondary mx-auto mb-3" style="width: 150px; height: 150px; font-size: 3rem;">
                        <i class="fa-solid fa-user"></i>
                    </div>
                <?php endif; ?>
                
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($member['name']) ?></h4>
                <p class="text-muted mb-3"><?= htmlspecialchars($member['role']) ?></p>
                
                <span class="badge <?= $member['status'] === 'active' ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25' ?> px-3 py-2">
                    <?= ucfirst($member['status'] ?? 'active') ?>
                </span>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Profile Details</h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="text-muted fw-bold mb-2">Bio</h6>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($member['bio'] ?? 'No bio provided.')) ?></p>
                </div>
                
                <div class="row mb-4">
                    <div class="col-sm-4">
                        <h6 class="text-muted fw-bold mb-2">Sort Order</h6>
                        <p class="mb-0"><?= htmlspecialchars($member['sortOrder'] ?? '0') ?></p>
                    </div>
                </div>
                
                <h6 class="text-muted fw-bold mb-3">Social Links</h6>
                
                <div class="list-group">
                    <?php if (!empty($member['social']['linkedin'])): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fa-brands fa-linkedin text-primary me-2"></i> LinkedIn
                                <br>
                                <a href="<?= htmlspecialchars($member['social']['linkedin']) ?>" target="_blank" class="text-muted small"><?= htmlspecialchars($member['social']['linkedin']) ?></a>
                            </div>
                            <span class="badge <?= !empty($member['social']['linkedin_active']) ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                <?= !empty($member['social']['linkedin_active']) ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($member['social']['twitter'])): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fa-brands fa-twitter text-info me-2"></i> Twitter
                                <br>
                                <a href="<?= htmlspecialchars($member['social']['twitter']) ?>" target="_blank" class="text-muted small"><?= htmlspecialchars($member['social']['twitter']) ?></a>
                            </div>
                            <span class="badge <?= !empty($member['social']['twitter_active']) ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                <?= !empty($member['social']['twitter_active']) ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($member['social']['github'])): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fa-brands fa-github text-dark me-2"></i> GitHub
                                <br>
                                <a href="<?= htmlspecialchars($member['social']['github']) ?>" target="_blank" class="text-muted small"><?= htmlspecialchars($member['social']['github']) ?></a>
                            </div>
                            <span class="badge <?= !empty($member['social']['github_active']) ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                <?= !empty($member['social']['github_active']) ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($member['social']['customs'])): ?>
                        <?php foreach ($member['social']['customs'] as $custom): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="<?= htmlspecialchars($custom['icon']) ?> me-2"></i> Custom
                                    <br>
                                    <a href="<?= htmlspecialchars($custom['url']) ?>" target="_blank" class="text-muted small"><?= htmlspecialchars($custom['url']) ?></a>
                                </div>
                                <span class="badge <?= !empty($custom['active']) ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                    <?= !empty($custom['active']) ? 'Active' : 'Inactive' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <?php if (empty($member['social']['linkedin']) && empty($member['social']['twitter']) && empty($member['social']['github']) && empty($member['social']['customs'])): ?>
                        <div class="list-group-item text-muted">No social links added.</div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer bg-white py-3">
                <a href="<?= App::url('/admin/team/edit/' . $member['_id']) ?>" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>
    </div>
</div>
