<?php
/** Header global — dipakai index.php & 404.php */
$pageTitle = $pageTitle ?? 'PT. Naharani Mandala Niaga — Pengadaan, Konveksi & Logistik';
$pageDesc  = $pageDesc  ?? (string) cfg('brand.description', '');
$isHome    = $isHome    ?? false;
$ogType    = $ogType    ?? 'website';
$jsonLd    = $jsonLd    ?? [];
$baseUrl   = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/');
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#060b18">
<meta name="color-scheme" content="dark">
<link rel="canonical" href="<?= e('https://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">

<!-- Open Graph -->
<meta property="og:type" content="<?= e($ogType) ?>">
<?php if ($ogType === 'article'): ?>
<meta property="article:published_time" content="<?= e($articleDate ?? '') ?>">
<meta property="article:section" content="<?= e($articleCategory ?? '') ?>">
<?php endif; ?>
<meta property="og:site_name" content="<?= e(cfg('brand.name', 'NMN Corporation')) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="<?= e('https://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $baseUrl . '/assets/img/og-image.jpg') ?>">
<meta property="og:locale" content="id_ID">
<meta name="twitter:card" content="summary_large_image">

<!-- Favicon -->
<link rel="icon" type="image/png" href="<?= asset('/assets/img/favicon.png') ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= asset('/assets/img/favicon-192.png') ?>">
<link rel="apple-touch-icon" href="<?= asset('/assets/img/favicon-192.png') ?>">

<!-- Font (preconnect + swap) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">

<link rel="stylesheet" href="<?= asset('/assets/css/style.css') ?>">
<link rel="preload" as="image" href="<?= asset('/assets/img/logo-chip.png') ?>" media="(min-width: 768px)">

<!-- Data terstruktur: Organisasi -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": <?= json_encode(cfg('brand.legal', '')) ?>,
  "alternateName": <?= json_encode(cfg('brand.name', '')) ?>,
  "url": <?= json_encode('https://' . ($_SERVER['HTTP_HOST'] ?? '')) ?>,
  "logo": <?= json_encode('https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/assets/img/logo-full.png') ?>,
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Botanica, Jl. Dr Djunjunan No. 143-149, GF - C08, Pajajaran",
    "addressLocality": "Kota Bandung",
    "addressRegion": "Jawa Barat",
    "postalCode": "40161",
    "addressCountry": "ID"
  },
  "areaServed": "Indonesia",
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "contactType": "customer service",
      "telephone": "+62-838-4900-0708",
      "email": "admin@nmncorporation.web.id",
      "name": "Ms. Na Hari Andazani (Direktur Utama)",
      "availableLanguage": ["id"]
    },
    {
      "@type": "ContactPoint",
      "contactType": "sales",
      "telephone": "+62-851-8725-8026",
      "email": "info@nmncorporation.web.id",
      "name": "Mr. Ramayandi (Manager Operasional)",
      "availableLanguage": ["id"]
    }
  ],
  "knowsAbout": ["Perdagangan Besar", "Pengadaan ATK", "Perlengkapan Kantor", "Peralatan Teknik", "Safety Equipment", "Konveksi dan Seragam Kerja", "Tekstil", "Souvenir Korporat", "Jasa Angkutan Barang", "Penyewaan Kendaraan", "KBLI 46902", "KBLI 14111", "KBLI 52311"]
}
</script>
<?php foreach ($jsonLd as $ldBlock): ?>
<script type="application/ld+json">
<?= json_encode($ldBlock, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<?php endforeach; ?>
</head>
<body class="<?= $isHome ? 'is-home' : '' ?>">

<!-- Preloader -->
<div id="preloader" aria-hidden="true">
  <div class="preloader__ring"><span></span></div>
  <div class="preloader__brand">NAHARANI MANDALA <em>NIAGA</em></div>
</div>

<!-- Progress bar scroll -->
<div id="progress" aria-hidden="true"></div>

<!-- Latar futuristik -->
<div class="fx" aria-hidden="true">
  <div class="fx__aurora"></div>
  <div class="fx__grid"></div>
  <div class="fx__vignette"></div>
  <canvas id="particles"></canvas>
</div>

<a class="skip-link" href="#beranda">Langsung ke konten</a>

<!-- Navigasi -->
<header class="nav" id="topbar">
  <div class="nav__inner container">
    <a class="nav__brand" href="#beranda" aria-label="<?= e(cfg('brand.legal')) ?> — beranda">
      <img src="<?= asset('/assets/img/logo-chip.png') ?>" alt="Logo PT. Naharani Mandala Niaga" width="46" height="24" class="nav__logo">
      <span class="nav__name">
        <strong>Naharani Mandala Niaga</strong>
        <small>Pengadaan · Konveksi · Logistik</small>
      </span>
    </a>

    <nav class="nav__links" id="navLinks" aria-label="Navigasi utama">
      <?php foreach (cfg('nav', []) as $item): ?>
        <a href="<?= e($item['href'] ?? ('#' . $item['id'])) ?>"><?= e($item['label']) ?></a>
      <?php endforeach; ?>
      <a class="btn btn--gold btn--sm nav__cta" href="#kontak">Konsultasi&nbsp;Gratis</a>
    </nav>

    <button class="nav__burger" id="navBurger" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<main id="main">
