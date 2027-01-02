<?php
use App\Core\App;
?>

<!-- Page Header -->
<header class="page-header reveal">
    <div class="container">
        <h1 class="page-title">About Us</h1>
        <?php if (!isset($about['story_active']) || $about['story_active']): ?>
        <p style="font-size: 1.25rem; margin: 0 auto; color: var(--color-text-secondary);">
            <?= nl2br(htmlspecialchars($about['story'] ?? 'We are a team of passionate creators, strategists, and technologists dedicated to building exceptional digital products.')) ?>
        </p>
        <?php endif; ?>
    </div>
</header>

<!-- Story/Mission Section -->
<?php 
$generalActive = !isset($about['general_active']) || $about['general_active'];
$missionActive = !isset($about['mission_active']) || $about['mission_active'];
$visionActive = !isset($about['vision_active']) || $about['vision_active'];
$aboutImgActive = !isset($about['about_image_active']) || $about['about_image_active'];
?>
<?php if ($generalActive && ($missionActive || $visionActive || $aboutImgActive)): ?>
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem; align-items: center;">
            <?php if ($missionActive || $visionActive): ?>
            <div class="reveal-left">
                <?php if ($missionActive): ?>
                    <h2 style="margin-bottom: 1.5rem;">Our Mission</h2>
                    <p style="font-size: 1.125rem; color: var(--color-text-primary); margin-bottom: 2rem;">
                        <?= nl2br(htmlspecialchars($about['mission'] ?? 'To empower businesses with cutting-edge digital solutions.')) ?>
                    </p>
                <?php endif; ?>

                <?php if ($visionActive): ?>
                    <h2 style="margin-bottom: 1.5rem;">Our Vision</h2>
                    <p>
                        <?= nl2br(htmlspecialchars($about['vision'] ?? 'To be the most trusted digital transformation partner.')) ?>
                    </p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($aboutImgActive): ?>
            <div class="reveal-right" style="position: relative;">
                <?php if (!empty($about['image']['url'])): ?>
                    <img src="<?= htmlspecialchars($about['image']['url']) ?>" alt="About Us" class="float-anim" style="width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: var(--radius-lg); border: 1px solid var(--color-border); box-shadow: var(--shadow-lg);">
                <?php else: ?>
                    <div style="aspect-ratio: 4/3; background: linear-gradient(135deg, rgba(108, 99, 255, 0.2) 0%, rgba(0, 212, 170, 0.2) 100%); border-radius: var(--radius-lg); border: 1px solid var(--color-border); position: relative; overflow: hidden;" class="float-anim">
                        <div style="position: absolute; inset: 0; background: radial-gradient(circle at center, rgba(255,255,255,0.1) 0%, transparent 60%);"></div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Values & Why Choose Us Section -->
<?php 
$valuesActive = !isset($about['values_active']) || $about['values_active'];
$whyActive = !isset($about['why_active']) || $about['why_active'];
?>
<?php if ($valuesActive || $whyActive): ?>
<section class="section" style="background: var(--color-bg-elevated);">
    <div class="container">
        <div class="row" style="gap: 4rem;">
            <!-- Values -->
            <?php if ($valuesActive): ?>
            <div class="<?= $whyActive ? 'col-md-5' : 'col-md-12' ?> reveal-left">
                <span class="hero-eyebrow">Our Principles</span>
                <h2 style="margin-bottom: 2rem;">Core Values</h2>
                <?php foreach ($about['values'] ?? [] as $val): ?>
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="color: var(--color-primary); font-size: 1.25rem; margin-bottom: 0.5rem;"><?= htmlspecialchars($val['title']) ?></h4>
                        <p style="color: var(--color-text-secondary);"><?= htmlspecialchars($val['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <!-- Why Choose Us -->
            <?php if ($whyActive): ?>
            <div class="<?= $valuesActive ? 'col-md-6' : 'col-md-12' ?> reveal-right">
                <span class="hero-eyebrow">Why Clients Choose Us</span>
                <h2 style="margin-bottom: 2rem;">Our Advantages</h2>
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach ($about['whyChooseUs'] ?? [] as $why): ?>
                        <div class="card" style="padding: 1.5rem; border: 1px solid var(--color-border); background: var(--color-bg-elevated); display: flex; gap: 1rem; align-items: flex-start;">
                            <div style="color: var(--color-primary); font-size: 1.5rem;"><i class="fa-solid fa-check-circle"></i></div>
                            <div>
                                <h4 style="margin-bottom: 0.25rem; font-size: 1.125rem;"><?= htmlspecialchars($why['title']) ?></h4>
                                <p style="margin-bottom: 0; font-size: 0.875rem; color: var(--color-text-secondary);"><?= htmlspecialchars($why['description']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- Founder Section -->
<?php 
$founder = $about['founder'] ?? [];
$founderSectionActive = !isset($about['founder_active']) || $about['founder_active'];
$eyebrowActive = !isset($founder['eyebrow_active']) || $founder['eyebrow_active'];
$titleActive = !isset($founder['title_active']) || $founder['title_active'];
$imageActive = !isset($founder['image_active']) || $founder['image_active'];
$nameActive = !isset($founder['name_active']) || $founder['name_active'];
$descActive = !isset($founder['description_active']) || $founder['description_active'];
$quoteActive = !isset($founder['quote_active']) || $founder['quote_active'];
$ctaActive = !isset($founder['cta_active']) || $founder['cta_active'];
$btnActive = !isset($founder['btn_active']) || $founder['btn_active'];

$hasLeftColumn = ($imageActive || $nameActive);
$hasRightColumn = ($eyebrowActive || $titleActive || $descActive || $quoteActive || $ctaActive || $btnActive);
?>
<?php if (!empty($founder) && $founderSectionActive && ($hasLeftColumn || $hasRightColumn)): ?>
<section class="section" id="founder">
    <div class="container reveal">
        <div class="founder-card shadow-sm">
            <div class="row align-items-center">
                <!-- Left: Image & Name Card -->
                <?php if ($hasLeftColumn): ?>
                <div class="col-md-5 mb-5 mb-md-0 border-end-md pe-md-4" style="position: relative;">
                    <div class="founder-image-container" style="position: relative; width: 100%; max-width: 380px; margin: 0 auto; padding-top: 1rem;">
                        <!-- Decorative Dots -->
                        <div class="founder-dots"></div>
                        
                        <!-- Circular Gradient Background with Rings -->
                        <div class="founder-circle">
                            <div class="founder-circle-ring-1"></div>
                            <div class="founder-circle-ring-2"></div>
                        </div>
                        
                        <!-- Founder Image -->
                        <?php if ($imageActive): ?>
                        <div style="position: relative; z-index: 2; text-align: center;">
                            <?php if (!empty($founder['image']['url'])): ?>
                                <img src="<?= htmlspecialchars($founder['image']['url']) ?>" alt="<?= htmlspecialchars($founder['name'] ?? 'Founder') ?>" class="founder-img">
                            <?php else: ?>
                                <div class="founder-img-placeholder"></div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Name & Role Card Badge -->
                        <?php if ($nameActive && (!empty($founder['name']) || !empty($founder['role']))): ?>
                        <div class="founder-name-card shadow-sm">
                            <?php if (!empty($founder['name'])): ?>
                                <div class="founder-name"><?= htmlspecialchars($founder['name']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($founder['role'])): ?>
                                <div class="founder-role"><?= htmlspecialchars($founder['role']) ?></div>
                            <?php endif; ?>
                            <div class="founder-card-line"></div>
                            <i class="fa-solid fa-quote-right quote-icon-small"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Right: Content -->
                <div class="<?= $hasLeftColumn ? 'col-md-7 ps-md-5' : 'col-md-12' ?> mt-5 mt-md-0 d-flex flex-column justify-content-center">
                    <?php if ($eyebrowActive && !empty($founder['eyebrow'])): ?>
                    <div class="founder-eyebrow-wrapper mb-3">
                        <span class="founder-eyebrow"><?= htmlspecialchars($founder['eyebrow']) ?></span>
                        <div class="eyebrow-line"></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($titleActive && !empty($founder['title'])): ?>
                    <h2 class="founder-title">
                        <?php 
                            $title = $founder['title'];
                            $highlight = $founder['highlight'] ?? '';
                            if (!empty($highlight)) {
                                $highlightSafe = htmlspecialchars($highlight);
                                $titleSafe = htmlspecialchars($title);
                                echo str_replace($highlightSafe, '<span class="founder-highlight">' . $highlightSafe . '</span>', $titleSafe);
                            } else {
                                echo htmlspecialchars($title);
                            }
                        ?>
                    </h2>
                    <?php endif; ?>
                    
                    <?php if ($descActive && !empty($founder['description'])): ?>
                    <p class="founder-desc mt-3">
                        <?= nl2br(htmlspecialchars($founder['description'])) ?>
                    </p>
                    <?php endif; ?>
                    
                    <!-- Quote Box with Fitted Quotes Layout -->
                    <?php if ($quoteActive && !empty($founder['quote'])): ?>
                    <div class="founder-quote-box mt-4">
                        <div class="founder-quote-inner">
                            <div class="founder-quote-mark quote-mark-left">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                            <p class="founder-quote-text">
                                <?= nl2br(htmlspecialchars($founder['quote'])) ?>
                            </p>
                            <div class="founder-quote-mark quote-mark-right">
                                <i class="fa-solid fa-quote-right"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Bottom CTA -->
                    <?php 
                    $showCtaText = ($ctaActive && !empty($founder['cta_text']));
                    $showBtn = ($btnActive && !empty($founder['btn_text']));
                    ?>
                    <?php if ($showCtaText || $showBtn): ?>
                    <div class="founder-cta-area d-flex align-items-center flex-wrap gap-4 mt-5">
                        <?php if ($showCtaText): ?>
                        <div class="founder-cta-text-wrapper d-flex flex-column">
                            <?php 
                                $ctaText = htmlspecialchars($founder['cta_text']);
                                $words = explode(' ', $ctaText);
                                if (count($words) > 1) {
                                    $lastWord = array_pop($words);
                                    echo '<span class="founder-cta-normal">' . implode(' ', $words) . '</span>';
                                    echo '<span class="founder-cta-cursive">' . $lastWord . '</span>';
                                } else {
                                    echo '<span class="founder-cta-normal">' . $ctaText . '</span>';
                                }
                            ?>
                        </div>
                        <?php endif; ?>

                        <?php if ($showBtn): ?>
                            <?php 
                                $rawUrl = trim($founder['btn_url'] ?? '/contact');
                                $targetUrl = !empty($rawUrl) ? $rawUrl : '/contact';
                                $isExternal = preg_match('#^https?://#i', $targetUrl);
                            ?>
                            <a href="<?= htmlspecialchars($targetUrl) ?>" <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="btn founder-btn">
                                <?= htmlspecialchars($founder['btn_text']) ?> <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&display=swap');

/* Founder Section Styles */
#founder {
    background-color: #f4f6f8;
    padding: 2rem 0 4rem;
}
.founder-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 2rem 1.5rem;
    box-shadow: 0 10px 50px rgba(0,0,0,0.04);
}

@media (min-width: 768px) {
    .founder-card {
        padding: 2.5rem 3rem;
    }
    .border-end-md {
        border-right: 1px solid rgba(0,0,0,0.04);
    }
}

/* Left Side Styling */
.founder-dots {
    position: absolute;
    top: 0;
    left: 0;
    width: 80px;
    height: 80px;
    background-image: radial-gradient(#d8b4fe 3px, transparent 3px);
    background-size: 20px 20px;
    z-index: 0;
    opacity: 0.6;
}
.founder-circle {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;
    aspect-ratio: 1;
    border-radius: 50%;
    background: radial-gradient(circle at top left, rgba(168, 85, 247, 0.15), rgba(59, 130, 246, 0.05));
    z-index: 1;
}
.founder-circle-ring-1 {
    position: absolute;
    top: -10px; left: -10px; right: -10px; bottom: -10px;
    border-radius: 50%;
    border: 1px solid rgba(168, 85, 247, 0.12);
}
.founder-circle-ring-2 {
    position: absolute;
    top: -30px; left: -30px; right: -30px; bottom: -30px;
    border-radius: 50%;
    border: 1px solid rgba(168, 85, 247, 0.06);
}
.founder-img {
    width: 100%;
    max-width: 360px;
    display: inline-block;
    object-fit: contain;
}
.founder-img-placeholder {
    width: 100%;
    aspect-ratio: 3/4;
    background: rgba(0,0,0,0.02);
    border-radius: 20px;
}
.founder-name-card {
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: #ffffff;
    padding: 1.25rem 1.75rem;
    border-radius: 16px;
    z-index: 3;
    width: 90%;
    max-width: 300px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.06);
    text-align: center;
    border: 1px solid rgba(0,0,0,0.04);
    overflow: hidden;
}
@media (min-width: 768px) {
    .founder-name-card {
        left: -20px;
        transform: none;
        padding: 1.25rem 2rem;
        width: auto;
        min-width: 250px;
        text-align: left;
    }
}
.founder-name {
    font-family: 'Caveat', cursive;
    font-size: 2.2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #8b5cf6, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: -5px;
    line-height: 1.2;
}
@media (min-width: 768px) {
    .founder-name { font-size: 2.8rem; margin-bottom: -10px; }
}
.founder-role {
    font-size: 0.85rem;
    color: #6b7280;
    font-weight: 600;
}
.founder-card-line {
    width: 30px;
    height: 3px;
    background: linear-gradient(90deg, #8b5cf6, #3b82f6);
    border-radius: 3px;
    margin-top: 0.8rem;
}
@media (max-width: 767px) {
    .founder-card-line { margin: 0.8rem auto 0 auto; }
}
.quote-icon-small {
    position: absolute;
    bottom: 12px;
    right: 15px;
    color: rgba(168, 85, 247, 0.25);
    font-size: 2.2rem;
    pointer-events: none;
}

/* Right Side Styling */
.founder-eyebrow {
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #8b5cf6;
    display: inline-block;
}
.eyebrow-line {
    width: 30px;
    height: 2px;
    background: linear-gradient(90deg, #8b5cf6, #3b82f6);
    margin-top: 4px;
}
.founder-title {
    font-size: 1.8rem;
    font-weight: 800;
    line-height: 1.25;
    color: #111827;
    margin-bottom: 0;
}
@media (min-width: 768px) {
    .founder-title { font-size: 2.5rem; }
}
[data-theme="dark"] .founder-title { color: #f9fafb; }
.founder-highlight {
    background: linear-gradient(135deg, #8b5cf6, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.founder-desc {
    font-size: 1.05rem;
    color: #4b5563;
    line-height: 1.8;
}
[data-theme="dark"] .founder-desc { color: #9ca3af; }

/* Quote Box Styling - Perfectly Fitted Without Any Overlap */
.founder-quote-box {
    background: linear-gradient(135deg, rgba(243, 244, 246, 0.75), rgba(238, 242, 255, 0.85));
    border-radius: 20px;
    padding: 1.5rem 1.75rem;
    position: relative;
    border: 1px solid rgba(168, 85, 247, 0.12);
    box-shadow: 0 4px 20px rgba(168, 85, 247, 0.04);
}
[data-theme="dark"] .founder-quote-box { 
    background: linear-gradient(135deg, rgba(30, 30, 48, 0.85), rgba(38, 38, 58, 0.9)); 
    border-color: rgba(168, 85, 247, 0.2);
}
.founder-quote-inner {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}
.founder-quote-mark {
    flex-shrink: 0;
    color: #a855f7;
    opacity: 0.75;
    font-size: 1.8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}
[data-theme="dark"] .founder-quote-mark {
    color: #c084fc;
    opacity: 0.9;
}
.founder-quote-text {
    flex: 1;
    font-size: 1.05rem;
    line-height: 1.6;
    color: #374151;
    margin: 0;
    font-weight: 500;
}
[data-theme="dark"] .founder-quote-text { color: #d1d5db; }

/* Bottom CTA Styling */
.founder-cta-normal {
    font-size: 1rem;
    font-weight: 500;
    color: #4b5563;
    margin-bottom: -15px;
    position: relative;
    z-index: 2;
}
[data-theme="dark"] .founder-cta-normal { color: #9ca3af; }
.founder-cta-cursive {
    font-family: 'Caveat', cursive;
    font-size: 3rem;
    font-weight: 700;
    background: linear-gradient(135deg, #8b5cf6, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    line-height: 1;
}
.founder-btn {
    background: linear-gradient(135deg, #8b5cf6, #3b82f6);
    color: white !important;
    border: none;
    border-radius: 10px;
    padding: 0.9rem 1.8rem;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: inline-flex;
    align-items: center;
}
.founder-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
}

[data-theme="dark"] #founder { background-color: var(--color-bg-dark); }
[data-theme="dark"] .founder-card { background: #1a1a2e; }
[data-theme="dark"] .founder-name-card { background: #1a1a2e; border-color: rgba(255,255,255,0.05); }
</style>
<?php endif; ?>

<!-- Stats -->
<?php if (!empty($stats)): ?>
<section class="trust-strip reveal">
    <div class="container">
        <div class="trust-content" style="justify-content: space-around;">
            <?php foreach ($stats as $stat): ?>
                <div class="trust-stat" style="align-items: center; text-align: center;">
                    <span class="trust-stat-val"><?= htmlspecialchars($stat['value']) ?></span>
                    <span class="trust-stat-label"><?= htmlspecialchars($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Team Section -->
<?php if (!empty($team)): ?>
<section class="section team-react-section" style="position: relative; overflow: hidden; padding: 2rem 0 1rem 0;">
    <!-- Background Grid -->
    <div style="position: absolute; inset: 0; z-index: 0; opacity: 0.05;">
        <svg style="height: 100%; width: 100%;" fill="none">
            <defs>
                <pattern id="grid" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                    <path d="M20 0L0 0 0 20" fill="none" stroke="currentColor" stroke-width="0.5"></path>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)"></rect>
        </svg>
    </div>

    <div class="container" style="position: relative; z-index: 10;">
        <div class="team-header-wrapper reveal" style="margin-bottom: 1.5rem;">
            <h2 class="team-heading">
                <span style="display: block; font-size: 1.5rem; color: #3b82f6; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 500;">O U R</span>
                CREATIVE TEAM
            </h2>
            <p class="team-subtitle" style="max-width: 700px; margin: 0.5rem auto 0;">The creative minds behind our digital solutions</p>
        </div>
        
        <!-- Swiper CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

        <div class="swiper team-swiper" style="padding: 0.5rem 0 1rem 0; margin-bottom: 0;">
            <div class="swiper-wrapper">
            <?php 
                $originalTeamCount = count($team);
                $displayTeam = ($originalTeamCount > 1 && $originalTeamCount < 10) ? array_merge($team, $team) : $team;
                $teamCounter = 1; 
                $globalTeamGap = isset($about['team_image_text_gap']) ? (int)$about['team_image_text_gap'] : 35;
                $globalTeamImgHeight = isset($about['team_image_max_height']) ? (int)$about['team_image_max_height'] : 250;
            ?>
            <?php foreach ($displayTeam as $member): ?>
                <?php 
                    $themes = ['theme-purple', 'theme-blue', 'theme-orange'];
                    $cardTheme = $member['cardTheme'] ?? 'auto';
                    $customColor = (!empty($member['cardColor']) && preg_match('/^#[0-9a-fA-F]{6}$/', $member['cardColor'])) ? $member['cardColor'] : '#f97316';
                    if (in_array($cardTheme, ['purple', 'blue', 'orange'], true)) {
                        $theme = 'theme-' . $cardTheme;
                    } elseif ($cardTheme === 'custom') {
                        $theme = '';
                    } else {
                        $theme = $themes[($teamCounter - 1) % 3];
                    }
                    $bgStyle = ($cardTheme === 'custom') ? "style=\"background: linear-gradient(135deg, {$customColor} 0%, {$customColor}24 100%);\"" : '';
                    $indexStyle = ($cardTheme === 'custom') ? "style=\"color: {$customColor}; border-color: {$customColor};\"" : '';
                    $cardTextTheme = $member['cardTextTheme'] ?? 'auto';
                    $customTextColor = (!empty($member['cardTextColor']) && preg_match('/^#[0-9a-fA-F]{6}$/', $member['cardTextColor'])) ? $member['cardTextColor'] : '#0f172a';
                    $roleStyle = ($cardTextTheme === 'custom')
                        ? "style=\"color: {$customTextColor};\""
                        : (($cardTheme === 'custom') ? "style=\"color: {$customColor};\"" : '');
                    $memberGap = (isset($member['imageTextGap']) && $member['imageTextGap'] !== '' && $member['imageTextGap'] !== null) ? (int)$member['imageTextGap'] : $globalTeamGap;
                    $memberImgHeight = (isset($member['imageMaxHeight']) && $member['imageMaxHeight'] !== '' && $member['imageMaxHeight'] !== null) ? (int)$member['imageMaxHeight'] : $globalTeamImgHeight;
                ?>
                <div class="swiper-slide" style="width: min(350px, 85vw);">
                    <div class="profile-card <?= $theme ?> reveal-scale delay-<?= (($teamCounter - 1) % 4 + 1) * 100 ?>">
                        <div class="profile-card-top">
                            <div class="profile-card-bg" <?= $bgStyle ?>></div>
                            <div class="profile-card-index" <?= $indexStyle ?>><?= sprintf("%02d", (($teamCounter++ - 1) % $originalTeamCount) + 1) ?></div>
                            <?php if (!empty($member['photo']['url'])): ?>
                                <img class="profile-card-img" src="<?= htmlspecialchars($member['photo']['url']) ?>" alt="<?= htmlspecialchars($member['name']) ?>" style="max-height: <?= $memberImgHeight ?>px;">
                            <?php else: ?>
                                <div class="profile-card-img placeholder-icon">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="profile-card-content" style="padding-top: <?= $memberGap ?>px;">
                            <h3 class="profile-name"><?= htmlspecialchars($member['name']) ?></h3>
                            <span class="profile-role" <?= $roleStyle ?>><?= htmlspecialchars($member['role']) ?></span>
                            
                            <p class="profile-desc">
                                <?= htmlspecialchars(!empty($member['bio']) ? $member['bio'] : (!empty($member['quote']) ? $member['quote'] : 'Passionate developer focused on building clean and efficient solutions.')) ?>
                            </p>
                            
                            <!-- Stars -->
                            <?php
                                $showStars = !isset($member['showStars']) || $member['showStars'] === true || $member['showStars'] === '1' || $member['showStars'] === 1;
                                $starRating = max(1, min(5, (int)($member['starRating'] ?? 5)));
                            ?>
                            <?php if ($showStars): ?>
                            <div class="profile-stars">
                                <?php for($i = 0; $i < 5; $i++): ?>
                                <svg width="18" height="18" viewBox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.525.464a.5.5 0 0 1 .95 0l2.107 6.482a.5.5 0 0 0 .475.346h6.817a.5.5 0 0 1 .294.904l-5.515 4.007a.5.5 0 0 0-.181.559l2.106 6.483a.5.5 0 0 1-.77.559l-5.514-4.007a.5.5 0 0 0-.588 0l-5.514 4.007a.5.5 0 0 1-.77-.56l2.106-6.482a.5.5 0 0 0-.181-.56L.832 8.197a.5.5 0 0 1 .294-.904h6.817a.5.5 0 0 0 .475-.346z" fill="<?= $i < $starRating ? '#FF532E' : '#E2E8F0' ?>"/>
                                </svg>
                                <?php endfor; ?>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($member['social'])) { ?>
                                <div class="profile-social">
                                    <?php 
                                        $platforms = ['linkedin', 'twitter', 'github'];
                                        foreach ($platforms as $platform) {
                                            $isActive = isset($member['social'][$platform . '_active']) ? $member['social'][$platform . '_active'] === '1' : true;
                                            if (!empty($member['social'][$platform]) && $isActive) {
                                    ?>
                                            <a href="<?= htmlspecialchars($member['social'][$platform]) ?>" target="_blank" rel="noopener">
                                                <i class="fa-brands fa-<?= $platform ?>"></i>
                                            </a>
                                    <?php 
                                            }
                                        }
                                        
                                        if (!empty($member['social']['customs']) && is_array($member['social']['customs'])) {
                                            foreach ($member['social']['customs'] as $custom) {
                                                $isCustomActive = isset($custom['active']) ? ($custom['active'] === '1' || $custom['active'] === true) : true;
                                                if (!empty($custom['url']) && !empty($custom['icon']) && $isCustomActive) {
                                        ?>
                                                <a href="<?= htmlspecialchars($custom['url']) ?>" target="_blank" rel="noopener">
                                                    <i class="<?= htmlspecialchars($custom['icon']) ?>"></i>
                                                </a>
                                        <?php
                                                }
                                            }
                                        } elseif (!empty($member['social']['customUrl']) && !empty($member['social']['customIcon'])) {
                                        ?>
                                                <a href="<?= htmlspecialchars($member['social']['customUrl']) ?>" target="_blank" rel="noopener">
                                                    <i class="<?= htmlspecialchars($member['social']['customIcon']) ?>"></i>
                                                </a>
                                        <?php 
                                        } 
                                        ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div> <!-- /profile-card -->
                </div> <!-- /swiper-slide -->
            <?php endforeach; ?>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalOriginal = <?= count($team) ?>;
    const paginationEl = document.querySelector('.team-swiper .swiper-pagination');
    new Swiper('.team-swiper', {
        effect: 'coverflow',
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: 'auto',
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        coverflowEffect: {
            rotate: 0,
            stretch: 0,
            depth: 100,
            modifier: 1,
            slideShadows: false,
        },
        spaceBetween: 50,
        on: {
            init: function (s) {
                if (!paginationEl) return;
                paginationEl.innerHTML = '';
                for (let i = 0; i < totalOriginal; i++) {
                    const dot = document.createElement('span');
                    dot.className = 'swiper-pagination-bullet' + (i === (s.realIndex % totalOriginal) ? ' swiper-pagination-bullet-active' : '');
                    dot.style.cursor = 'pointer';
                    dot.addEventListener('click', () => s.slideToLoop(i));
                    paginationEl.appendChild(dot);
                }
            },
            slideChange: function (s) {
                if (!paginationEl) return;
                const activeIdx = s.realIndex % totalOriginal;
                const dots = paginationEl.querySelectorAll('.swiper-pagination-bullet');
                dots.forEach((dot, idx) => {
                    dot.classList.toggle('swiper-pagination-bullet-active', idx === activeIdx);
                });
            }
        }
    });
});
</script>
<?php endif; ?>

<!-- CTA -->
<section class="section-sm">
    <div class="container reveal">
        <div class="cta-section">
            <h2>Start Your Next Project</h2>
            <p style="margin-bottom: 2rem;">Ready to transform your digital presence? Let's build something amazing together.</p>
            <a href="<?= App::url('/contact') ?>" class="btn btn-primary">Get a Quote</a>
        </div>
    </div>
</section>
