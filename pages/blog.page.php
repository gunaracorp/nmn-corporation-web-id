<?php
/**
 * NMN CORPORATION — Blog Edukasi (Langkah 13 Roadmap)
 * Listing artikel dengan filter kategori; konten dari includes/content-blog.php.
 */

require dirname(__DIR__) . '/includes/functions.php';

$blog    = require dirname(__DIR__) . '/includes/content-blog.php';
$blogAll = $blog;

// Urutkan terbaru dahulu (aman bila penulis menambah entri tidak berurutan)
usort($blog, fn(array $a, array $b): int => strcmp($b['date'], $a['date']));

// Filter kategori (whitelist dari data, bukan input mentah)
$kategoriTersedia = array_values(array_unique(array_column($blogAll, 'category')));
$kat = clean_text($_GET['kat'] ?? '', 40);
if ($kat !== '' && !in_array($kat, $kategoriTersedia, true)) {
    $kat = '';
}
if ($kat !== '') {
    $blog = array_values(array_filter($blog, fn(array $a): bool => $a['category'] === $kat));
}

$baseUrl   = '';
$pageTitle = 'Blog & Panduan — PT. Naharani Mandala Niaga';
$pageDesc  = 'Panduan praktis pengadaan barang dan ATK, konveksi dan seragam kerja, angkutan barang dan rental kendaraan, serta legalitas usaha (KBLI) — ditulis dari lapangan.';
$jsonLd    = [
    [
        '@context'   => 'https://schema.org',
        '@type'      => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog'],
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type'    => 'Blog',
        'name'     => 'Blog & Panduan PT. Naharani Mandala Niaga',
        'url'      => 'https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/blog/',
        'inLanguage' => 'id-ID',
    ],
];

require dirname(__DIR__) . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Blog &amp; Panduan: <span class="grad-text">Ilmu dari Lapangan</span>';
$heroLead  = 'Panduan praktis pengadaan, konveksi, dan logistik — ditulis dari pengalaman melayani klien, bukan dari daftar isi.';
require dirname(__DIR__) . '/includes/page-hero.php';
?>

<!-- ══════════════ FILTER KATEGORI ══════════════ -->
<section class="section section--tight">
  <div class="container">
    <div class="chips" role="navigation" aria-label="Filter kategori artikel">
      <a class="chip-f <?= $kat === '' ? 'chip-f--on' : '' ?>" href="<?= e($baseUrl) ?>/blog/">Semua</a>
      <?php foreach ($kategoriTersedia as $k): ?>
        <a class="chip-f <?= $kat === $k ? 'chip-f--on' : '' ?>" href="<?= e($baseUrl) ?>/blog/?kat=<?= rawurlencode($k) ?>"><?= e($k) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="cards cards--blog">
      <?php foreach ($blog as $i => $a): ?>
        <article class="card card--post" data-reveal style="--d: <?= ($i % 3) * 80 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <div class="card__meta">
            <span class="badge badge--gold"><?= e($a['category']) ?></span>
            <time datetime="<?= e($a['date']) ?>"><?= e(tgl_id($a['date'])) ?></time>
          </div>
          <h3 class="card__title"><a href="/artikel/<?= rawurlencode($a['slug']) ?>/"><?= e($a['title']) ?></a></h3>
          <p class="card__desc"><?= e($a['excerpt']) ?></p>
          <div class="card__foot">
            <span><?= e(minute_baca($a)) ?> menit baca</span>
            <a class="link-gold" href="/artikel/<?= rawurlencode($a['slug']) ?>/">Baca artikel →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($blog === []): ?>
      <p class="note-strip">Belum ada artikel pada kategori ini — silakan pilih kategori lain.</p>
    <?php endif; ?>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
