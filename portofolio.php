<?php
/**
 * NMN CORPORATION — Portofolio Jenis Keluaran (Langkah 11 Roadmap)
 * Galeri jenis deliverable layanan; konten dari includes/content-portofolio.php.
 */

require __DIR__ . '/includes/functions.php';

$items = require __DIR__ . '/includes/content-portofolio.php';

$baseUrl   = '';
$pageTitle = 'Portofolio Keluaran Layanan — NMN Corporation';
$pageDesc  = 'Jenis keluaran kerja NMN Corporation: peta referensi koordinat, shapefile tapak WGS 84, paket berkas AMDALNET, kajian tata ruang, arsip dokumen, dan peta jalan perizinan.';
$jsonLd    = [
    [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Portofolio'],
        ],
    ],
];

/** Ilustrasi SVG dekoratif per jenis keluaran (stroke gold, tanpa gambar asli). */
function port_art(string $art): string
{
    $paths = [
        'map'  => '<path d="M6 33 17 26l10 5 15-8"/><path d="M6 33V11l11-4 10 4 15-5v22l-15 8-10-5-11 4z" fill="none"/><path d="M17 7v22M27 11v20"/><circle cx="24" cy="19" r="3.2"/><path d="M24 15.8v-2M24 22.2v2"/>',
        'shp'  => '<path d="M8 10 24 4l16 6v20l-16 6-16-6z" fill="none"/><path d="M8 10l16 7 16-7M24 17v19"/><circle cx="24" cy="17" r="2.6"/>',
        'doc'  => '<path d="M9 8h18l6 6v22H9z" fill="none"/><path d="M27 8v6h6"/><path d="M14 18h14M14 23h14M14 28h9"/><path d="M5 13v20h14" opacity=".45"/>',
        'grid' => '<path d="M6 8h36v28H6z" fill="none"/><path d="M6 17h36M6 27h36M18 8v28M30 8v28"/><rect x="19" y="18" width="10" height="8"/>',
        'pin'  => '<path d="M24 38s-10-8.4-10-15.6a10 10 0 1 1 20 0C34 29.6 24 38 24 38z" fill="none"/><circle cx="24" cy="22" r="3.6"/><path d="M10 42h28"/>',
        'chart'=> '<path d="M10 38V22M19 38V12M28 38V18M37 38V8" fill="none"/><path d="M6 42h36"/>',
    ];
    $d = $paths[$art] ?? $paths['chart'];
    return '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

require __DIR__ . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Portofolio: <span class="grad-text">Keluaran yang Dikirim</span>';
$heroLead  = 'Bukan janji layanan, melainkan jenis keluaran kerja yang Anda terima di tangan — peta, shapefile, berkas platform, dan arsip yang tertib.';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="section section--tight">
  <div class="container">
    <p class="note-strip">
      Galeri berikut memamerkan <strong>jenis keluaran</strong> layanan kami beserta spesifikasinya —
      contoh visual per proyek (tanpa data klien) dapat diminta melalui konsultasi awal.
    </p>

    <div class="cards cards--port">
      <?php foreach ($items as $i => $it): ?>
        <article class="card port-card" data-reveal data-tilt style="--d: <?= $i * 70 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <div class="port-card__art"><?= port_art((string) $it['art']) ?></div>
          <span class="badge badge--gold port-card__jenis"><?= e($it['jenis']) ?></span>
          <h3 class="card__title"><?= e($it['title']) ?></h3>
          <p class="card__desc"><?= e($it['desc']) ?></p>
          <ul class="card__points">
            <?php foreach ($it['specs'] as $sp): ?><li><?= e($sp) ?></li><?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cta-strip" data-reveal>
      <div>
        <p>Brosur digital satu halaman per pilar layanan — siap diunduh dan dibagikan:</p>
        <div class="brosur-links">
          <?php foreach (cfg('services', []) as $s): ?>
            <?php if (!empty($s['brosur']) && is_file(__DIR__ . '/' . $s['brosur'])): ?>
              <a class="chip-f" href="<?= e($s['brosur']) ?>" target="_blank" rel="noopener"><?= e($s['title']) ?> ↧</a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
