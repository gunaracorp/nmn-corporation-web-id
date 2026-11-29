<?php
/**
 * NMN CORPORATION — Studi Kasus (Langkah 10 Roadmap)
 * Kartu alur kerja standar; konten dari includes/content-studi-kasus.php.
 */

require dirname(__DIR__) . '/includes/functions.php';

$kasus    = require dirname(__DIR__) . '/includes/content-studi-kasus.php';
$adaContoh = (bool) array_filter($kasus, fn(array $k): bool => !empty($k['contoh']));

$baseUrl   = '';
$pageTitle = 'Studi Kasus — PT. Naharani Mandala Niaga';
$pageDesc  = 'Alur kerja pengadaan, konveksi, dan transportasi yang kami jalankan — dari konsultasi kebutuhan hingga serah terima terdokumentasi, dengan format kasus per pilar bisnis.';
$jsonLd    = [
    [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Studi Kasus'],
        ],
    ],
];

require dirname(__DIR__) . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Studi Kasus: <span class="grad-text">Alur yang Terbukti</span>';
$heroLead  = 'Setiap pesanan berjalan pada alur yang sama ketatnya — konsultasi, penawaran, eksekusi, QC, serah terima. Berikut pola pengerjaannya per jenis kebutuhan.';
require dirname(__DIR__) . '/includes/page-hero.php';
?>

<section class="section section--tight">
  <div class="container">

    <?php if ($adaContoh): ?>
      <p class="note-strip">
        Kartu di bawah adalah <strong>ilustrasi alur kerja standar</strong> per jenis kegiatan.
        Dokumentasi proyek klien (dengan izin tertulis) sedang disusun dan akan menggantikan entri ilustrasi ini.
      </p>
    <?php endif; ?>

    <div class="case-list">
      <?php foreach ($kasus as $i => $k): ?>
        <article class="case" data-reveal style="--d: <?= $i * 80 ?>ms">
          <div class="case__glow" aria-hidden="true"></div>
          <header class="case__head">
            <div class="case__num"><?= sprintf('%02d', $i + 1) ?></div>
            <div>
              <h2 class="case__title"><?= e($k['title']) ?></h2>
              <div class="case__jenis">
                <?php foreach (explode('·', (string) $k['jenis']) as $j): ?>
                  <span class="badge"><?= e(trim($j)) ?></span>
                <?php endforeach; ?>
                <?php if (!empty($k['contoh'])): ?><span class="badge badge--flag">Contoh Alur</span><?php endif; ?>
              </div>
            </div>
          </header>

          <p class="case__summary"><?= e($k['summary']) ?></p>

          <div class="case__grid">
            <div class="case__col">
              <h3>Situasi</h3>
              <p><?= e($k['situation']) ?></p>
            </div>
            <div class="case__col">
              <h3>Alur Pengerjaan</h3>
              <ol class="case__steps">
                <?php foreach ($k['steps'] as $step): ?><li><?= e($step) ?></li><?php endforeach; ?>
              </ol>
            </div>
            <div class="case__col">
              <h3>Hasil</h3>
              <ul class="case__results">
                <?php foreach ($k['result'] as $r): ?><li><span class="feature__check">✓</span><?= e($r) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cta-strip" data-reveal>
      <p>Kebutuhan Anda menyerupai salah satu pola di atas — atau lebih kompleks? Peta alurnya gratis di konsultasi awal.</p>
      <a class="btn btn--gold" href="/#kontak">Konsultasi Gratis <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
