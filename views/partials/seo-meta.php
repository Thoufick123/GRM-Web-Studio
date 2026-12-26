<?php 
// Ensure $seo is available, otherwise provide empty fallback
$seo = $seo ?? []; 
?>

<title><?= $seo['title'] ?? 'Business Portfolio' ?></title>
<meta name="description" content="<?= $seo['description'] ?? '' ?>">
<meta name="keywords" content="<?= $seo['keywords'] ?? '' ?>">
<link rel="canonical" href="<?= $seo['canonical'] ?? '' ?>">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="<?= $seo['og']['type'] ?? 'website' ?>">
<meta property="og:url" content="<?= $seo['og']['url'] ?? '' ?>">
<meta property="og:title" content="<?= $seo['og']['title'] ?? '' ?>">
<meta property="og:description" content="<?= $seo['og']['description'] ?? '' ?>">
<meta property="og:image" content="<?= $seo['og']['image'] ?? '' ?>">
<meta property="og:site_name" content="<?= $seo['og']['site_name'] ?? '' ?>">

<!-- Twitter -->
<meta property="twitter:card" content="<?= $seo['twitter']['card'] ?? 'summary_large_image' ?>">
<meta property="twitter:url" content="<?= $seo['og']['url'] ?? '' ?>">
<meta property="twitter:title" content="<?= $seo['twitter']['title'] ?? '' ?>">
<meta property="twitter:description" content="<?= $seo['twitter']['description'] ?? '' ?>">
<meta property="twitter:image" content="<?= $seo['twitter']['image'] ?? '' ?>">

<?php if (!empty($seo['analytics'])): ?>
    <!-- Google Analytics -->
    <?= $seo['analytics'] ?>
<?php endif; ?>
