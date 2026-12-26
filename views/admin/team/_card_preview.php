<?php
/**
 * Live Team Card Preview Partial
 * Expects optional: $previewName, $previewRole, $previewBio, $previewPhotoUrl, $previewGap, $previewHeight, $previewShowStars, $previewStars
 */
$pName = $previewName ?? 'Team Member';
$pRole = $previewRole ?? 'Full Stack Developer';
$pBio = $previewBio ?? 'Passionate developer focused on building clean and efficient solutions.';
$pPhoto = $previewPhotoUrl ?? '';
$pGap = (int)($previewGap ?? 35);
$pHeight = (int)($previewHeight ?? 250);
$pShowStars = $previewShowStars ?? true;
$pStars = max(1, min(5, (int)($previewStars ?? 5)));
?>
<div class="border rounded-3 bg-light p-3 mt-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small fw-bold text-uppercase text-muted" style="letter-spacing: 0.5px;"><i class="fa-solid fa-eye me-1 text-primary"></i>Live Card Preview</span>
        <span class="badge bg-white text-secondary border font-monospace" id="previewMetricsBadge" style="font-size: 0.7rem;">Gap: <?= $pGap ?>px | Img: <?= $pHeight ?>px</span>
    </div>
    <div style="height: 360px; overflow: hidden; display: flex; justify-content: center; align-items: flex-start; padding-top: 28px; background: radial-gradient(#e2e8f0 1px, transparent 1px) 0 0 / 12px 12px #f8fafc; border-radius: 10px;">
        <div id="liveTeamPreviewCard" style="width: 300px; background: #ffffff; border-radius: 18px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); transform: scale(0.76); transform-origin: top center; flex-shrink: 0;">
            <div style="position: relative; height: 185px; width: 100%;">
                <div style="position: absolute; inset: 0; border-radius: 18px 18px 0 0; background: linear-gradient(135deg, #f97316 0%, #fff7ed 100%); clip-path: polygon(0 0, 100% 0, 100% 70%, 0% 100%);"></div>
                <div style="position: absolute; top: 16px; right: 16px; width: 32px; height: 32px; background: #fff; border: 2px solid #f97316; color: #f97316; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; z-index: 3;">01</div>
                <img id="previewCardImg" src="<?= htmlspecialchars($pPhoto) ?>" alt="Preview" style="position: absolute; bottom: -20px; left: 50%; transform: translateX(-50%); max-height: <?= $pHeight ?>px; width: auto; max-width: 90%; object-fit: contain; z-index: 2; filter: drop-shadow(0 8px 12px rgba(0,0,0,0.18)); <?= empty($pPhoto) ? 'display: none;' : '' ?>">
                <div id="previewCardPlaceholder" style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 110px; height: 110px; border-radius: 50%; background: #e2e8f0; color: #94a3b8; display: <?= empty($pPhoto) ? 'flex' : 'none' ?>; align-items: center; justify-content: center; font-size: 2.5rem; z-index: 2;">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
            <div id="previewCardContent" style="padding: <?= $pGap ?>px 24px 24px 24px; text-align: left; position: relative; z-index: 4;">
                <div id="previewCardName" style="font-size: 1.35rem; font-weight: 700; color: #0f172a; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($pName) ?></div>
                <div id="previewCardRole" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #f97316; margin-bottom: 10px;"><?= htmlspecialchars($pRole) ?></div>
                <div id="previewCardBio" style="font-size: 0.85rem; color: #475569; line-height: 1.45; margin-bottom: 14px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($pBio) ?></div>
                <div id="previewCardStars" style="display: <?= $pShowStars ? 'flex' : 'none' ?>; gap: 4px; align-items: center;">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-solid fa-star preview-star-icon" data-star="<?= $i ?>" style="font-size: 0.95rem; color: <?= $i <= $pStars ? '#FF532E' : '#CBD5E1' ?>;"></i>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</div>
