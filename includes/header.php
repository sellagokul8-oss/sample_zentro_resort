<?php
require_once __DIR__ . '/function.php';
$page_title = $page_title ?? (APP_NAME . ' — ' . APP_TAGLINE);
$page_desc  = $page_desc  ?? 'ZENTRO RESORT — Where modern luxury meets timeless serenity. Ocean villas, private pools, world-class dining, and Ayurvedic spa rituals.';
$page_image = $page_image ?? APP_URL . '/assets/images/og-cover.jpg';
$canonical  = $canonical  ?? (APP_URL . strtok($_SERVER['REQUEST_URI'], '?'));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#0b0a08">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(APP_NAME) ?>">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:image" content="<?= e($page_image) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page_title) ?>">
<meta name="twitter:description" content="<?= e($page_desc) ?>">
<meta name="twitter:image" content="<?= e($page_image) ?>">

<!-- Schema.org Resort -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Resort",
  "name": "<?= e(APP_NAME) ?>",
  "url": "<?= e(APP_URL) ?>",
  "telephone": "<?= e(APP_PHONE) ?>",
  "email": "<?= e(APP_EMAIL) ?>",
  "address": { "@type": "PostalAddress", "addressCountry": "IN", "addressLocality": "Marari Beach, Kerala" },
  "priceRange": "<?= e(APP_CURRENCY_SYMBOL) ?>6500 – <?= e(APP_CURRENCY_SYMBOL) ?>45000"
}
</script>

<!-- Google Fonts: Cormorant Garamond + Manrope -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome 6 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<!-- AOS Animations -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<!-- Swiper -->
<link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">

<!-- GLightbox -->
<link href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css" rel="stylesheet">

<!-- App Styles -->
<link href="<?= e(APP_URL) ?>/assets/css/style.css" rel="stylesheet">
<link href="<?= e(APP_URL) ?>/assets/css/animation.css" rel="stylesheet">
<link href="<?= e(APP_URL) ?>/assets/css/responsive.css" rel="stylesheet">
</head>
<body class="<?= e($body_class ?? '') ?>">

<!-- Page Loader -->
<div id="page-loader" class="page-loader">
  <div class="loader-mark">
    <span>Z</span><i></i>
  </div>
</div>
