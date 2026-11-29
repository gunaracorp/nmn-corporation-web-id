<?php
/**
 * NMN CORPORATION — Portofolio Jenis Keluaran (Langkah 11 Roadmap)
 * Galeri jenis deliverable layanan; konten dari includes/content-portofolio.php.
 */

require dirname(__DIR__) . '/includes/functions.php';

$items = require dirname(__DIR__) . '/includes/content-portofolio.php';

$baseUrl   = '';
$pageTitle = 'Portofolio Keluaran Layanan — PT. Naharani Mandala Niaga';
$pageDesc  = 'Jenis keluaran kerja PT. Naharani Mandala Niaga: katalog produk multi-kategori, quotation dan dokumen pengadaan, sampling seragam, rencana distribusi, dan armada sewa dengan sopir.';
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
        'katalog' => '<rect x="8" y="10" width="32" height="30" rx="3"/><path d="M14 18h20M14 24h14"/><circle cx="33" cy="33" r="4"/><path d="M30 33h6M33 30v6"/>',
        'shirt'   => '<path d="M18 12a6 6 0 0 0 12 0"/><path d="m18 12-6 3.5 2.6 6L18 19.5V36h12V19.5l3.4 2 2.6-6L30 12"/><path d="M24 22v4M21 26h6"/>',
        'doc'     => '<path d="M9 8h18l6 6v22H9z" fill="none"/><path d="M27 8v6h6"/><path d="M14 18h14M14 23h14M14 28h9"/><path d="M5 13v20h14" opacity=".45"/>',
        'bundle'  => '<path d="M6 22h36v16H6z" fill="none"/><path d="M6 22v-6h36v6M10 22v-3h28v3"/><path d="M20 28h8M24 28v4"/><path d="M14 38v4M34 38v4"/>',
        'route'   => '<path d="M8 38c10 0 4-14 12-14s6 14 16 14"/><circle cx="8" cy="38" r="3" fill="none"/><circle cx="36" cy="38" r="3" fill="none"/><path d="M28 24h8v-8"/><path d="M32 12l4 4 4-4" opacity=".0"/><path d="M31 13h9v9"/>',
        'car'     => '<path d="M10 22l2.5-7a2.5 2.5 0 0 1 2.4-1.8h18.2a2.5 2.5 0 0 1 2.4 1.8L38 22"/><path d="M9 22h30a2 2 0 0 1 2 2v7h-4M7 31v-7a2 2 0 0 1 2-2"/><path d="M7 31h4M35 31h4"/><circle cx="14" cy="31" r="3.4" fill="none"/><circle cx="34" cy="31" r="3.4" fill="none"/><path d="M17.4 31h13.2"/>',
    ];
    $d = $paths[$art] ?? $paths['katalog'];
    return '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

require dirname(__DIR__) . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Portofolio: <span class="grad-text">Keluaran yang Dikirim</span>';
$heroLead  = 'Bukan janji layanan, melainkan jenis keluaran kerja yang Anda terima di tangan — katalog, dokumen pengadaan, sampel produksi, dan jadwal distribusi yang tertib.';
require dirname(__DIR__) . '/includes/page-hero.php';
?>

<section class="section section--tight">
  <div class="container">
    <p class="note-strip">
      Galeri berikut memamerkan <strong>jenis keluaran</strong> layanan kami beserta spesifikasinya —
      contoh nyata per pesanan (tanpa data klien) dapat diminta melalui konsultasi awal.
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
        <p>Brosur digital satu halaman per pilar bisnis — siap diunduh dan dibagikan:</p>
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

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
