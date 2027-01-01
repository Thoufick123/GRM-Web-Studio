<?php
/**
 * Live Team Card Preview Partial
 * Expects optional: $previewName, $previewRole, $previewBio, $previewPhotoUrl, $previewGap, $previewHeight, $previewShowStars, $previewStars, $previewTheme, $previewColor
 */
$pName = $previewName ?? 'Team Member';
$pRole = $previewRole ?? 'Full Stack Developer';
$pBio = $previewBio ?? 'Passionate developer focused on building clean and efficient solutions.';
$pPhoto = $previewPhotoUrl ?? '';
$pGap = (int)($previewGap ?? 35);
$pHeight = (int)($previewHeight ?? 250);
$pShowStars = $previewShowStars ?? true;
$pStars = max(1, min(5, (int)($previewStars ?? 5)));
$pTheme = $previewTheme ?? 'auto';
$pColor = (!empty($previewColor) && preg_match('/^#[0-9a-fA-F]{6}$/', $previewColor)) ? $previewColor : '#f97316';
$pTextTheme = $previewTextTheme ?? 'auto';
$pTextColor = (!empty($previewTextColor) && preg_match('/^#[0-9a-fA-F]{6}$/', $previewTextColor)) ? $previewTextColor : '#0f172a';
$pNameColor = ($pTextTheme === 'custom') ? $pTextColor : '#0f172a';
$pBioColor = ($pTextTheme === 'custom') ? $pTextColor : '#475569';

$themeColors = [
    'purple' => ['grad' => 'linear-gradient(135deg, #a855f7 0%, #f3e8ff 100%)', 'accent' => '#a855f7'],
    'blue'   => ['grad' => 'linear-gradient(135deg, #3b82f6 0%, #eff6ff 100%)', 'accent' => '#3b82f6'],
    'orange' => ['grad' => 'linear-gradient(135deg, #f97316 0%, #fff7ed 100%)', 'accent' => '#f97316'],
    'auto'   => ['grad' => 'linear-gradient(135deg, #f97316 0%, #fff7ed 100%)', 'accent' => '#f97316'],
    'custom' => ['grad' => "linear-gradient(135deg, {$pColor} 0%, {$pColor}24 100%)", 'accent' => $pColor],
];
$activePalette = $themeColors[$pTheme] ?? $themeColors['auto'];
?>
<div class="border rounded-4 bg-white shadow-sm p-3">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <span class="small fw-bold text-uppercase text-primary" style="letter-spacing: 0.6px;"><i class="fa-solid fa-eye me-2"></i>Live Card Preview</span>
        <span class="badge bg-light text-secondary border font-monospace" id="previewMetricsBadge" style="font-size: 0.72rem;">Gap: <?= $pGap ?>px | Img: <?= $pHeight ?>px</span>
    </div>
    <div style="min-height: 455px; display: flex; justify-content: center; align-items: flex-start; padding: 36px 12px 24px; background: radial-gradient(#cbd5e1 1px, transparent 1px) 0 0 / 14px 14px #f8fafc; border-radius: 12px; overflow: hidden;">
        <div id="liveTeamPreviewCard" style="width: 320px; background: #ffffff; border-radius: 20px; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.09); transform: scale(0.92); transform-origin: top center; flex-shrink: 0;">
            <div style="position: relative; height: 195px; width: 100%;">
                <div id="previewCardBg" style="position: absolute; inset: 0; border-radius: 20px 20px 0 0; background: <?= $activePalette['grad'] ?>; clip-path: polygon(0 0, 100% 0, 100% 70%, 0% 100%);"></div>
                <div id="previewCardIndex" style="position: absolute; top: 18px; right: 18px; width: 34px; height: 34px; background: #fff; border: 2px solid <?= $activePalette['accent'] ?>; color: <?= $activePalette['accent'] ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; z-index: 3;">01</div>
                <img id="previewCardImg" src="<?= htmlspecialchars($pPhoto) ?>" alt="Preview" style="position: absolute; bottom: -20px; left: 50%; transform: translateX(-50%); max-height: <?= $pHeight ?>px; width: auto; max-width: 90%; object-fit: contain; z-index: 2; filter: drop-shadow(0 8px 14px rgba(0,0,0,0.18)); <?= empty($pPhoto) ? 'display: none;' : '' ?>">
                <div id="previewCardPlaceholder" style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 115px; height: 115px; border-radius: 50%; background: #e2e8f0; color: #94a3b8; display: <?= empty($pPhoto) ? 'flex' : 'none' ?>; align-items: center; justify-content: center; font-size: 2.6rem; z-index: 2;">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
            <div id="previewCardContent" style="padding: <?= $pGap ?>px 26px 26px 26px; text-align: left; position: relative; z-index: 4;">
                <div id="previewCardName" style="font-size: 1.4rem; font-weight: 700; color: <?= $pNameColor ?>; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($pName) ?></div>
                <div id="previewCardRole" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.9px; color: <?= $activePalette['accent'] ?>; margin-bottom: 10px;"><?= htmlspecialchars($pRole) ?></div>
                <div id="previewCardBio" style="font-size: 0.88rem; color: <?= $pBioColor ?>; line-height: 1.5; margin-bottom: 14px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($pBio) ?></div>
                <div id="previewCardStars" style="display: <?= $pShowStars ? 'flex' : 'none' ?>; gap: 4px; align-items: center; margin-bottom: 14px;">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-solid fa-star preview-star-icon" data-star="<?= $i ?>" style="font-size: 0.95rem; color: <?= $i <= $pStars ? '#FF532E' : '#CBD5E1' ?>;"></i>
                    <?php endfor; ?>
                </div>
                <div id="previewCardSocial" style="display: flex; gap: 8px; align-items: center;"></div>
            </div>
        </div>
    </div>
</div>
