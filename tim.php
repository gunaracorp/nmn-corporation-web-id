<?php
/**
 * NMN CORPORATION — Tim & Bidang Keahlian (Langkah 12 Roadmap)
 * Struktur kompetensi per unit kerja; konten dari includes/content-tim.php.
 */

require __DIR__ . '/includes/functions.php';

$tim = require __DIR__ . '/includes/content-tim.php';

$baseUrl   = '';
$pageTitle = 'Tim & Bidang Keahlian — NMN Corporation';
$pageDesc  = 'Struktur kompetensi tim NMN Corporation: unit perizinan berusaha, tata ruang & KKPR, dokumen lingkungan, platform & pengarsipan, GIS, serta manajemen proyek.';
$jsonLd    = [
    [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tim & Keahlian'],
        ],
    ],
];

require __DIR__ . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Tim: <span class="grad-text">Enam Unit, Satu Meja</span>';
$heroLead  = 'Perizinan, tata ruang, lingkungan, platform, GIS, dan kendali proyek duduk dalam satu koordinasi — klien Anda tidak berpindah-pindah vendor.';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="section section--tight">
  <div class="container">

    <p class="note-strip">
      Halaman ini memperlihatkan <strong>struktur kompetensi</strong> tim kami per unit kerja.
      Profil personel bernama beserta kualifikasi formal ditambahkan setelah penyusunan data kepegawaian dan persetujuan publikasi.
    </p>

    <div class="cards cards--team">
      <?php foreach ($tim as $i => $u): ?>
        <article class="card team-card" data-reveal style="--d: <?= $i * 60 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <span class="card__icon"><?= service_icon($u['icon']) ?></span>
          <span class="badge badge--gold team-card__role"><?= e($u['role']) ?></span>
          <h3 class="card__title"><?= e($u['unit']) ?></h3>
          <p class="card__desc"><?= e($u['fokus']) ?></p>
          <ul class="card__points">
            <?php foreach ($u['skills'] as $sk): ?><li><?= e($sk) ?></li><?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cta-strip" data-reveal>
      <p>Enam unit ini bekerja mengikuti satu peta jalan yang sama — mulai dari konsultasi pertama Anda.</p>
      <a class="btn btn--gold" href="index.php#kontak">Jadwalkan Konsultasi <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
