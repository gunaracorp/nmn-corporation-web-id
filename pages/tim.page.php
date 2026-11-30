<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Pimpinan & Manajemen (v2.0)
 * Struktur pimpinan dari includes/content-tim.php + unit kompetensi pilar bisnis.
 */

require dirname(__DIR__) . '/includes/functions.php';

$pimpinan = require dirname(__DIR__) . '/includes/content-tim.php';

// Unit kompetensi (struktur kerja pilar bisnis)
$units = [
    [
        'icon'  => 'atk',
        'unit'  => 'Unit Pengadaan & Perdagangan',
        'role'  => 'Pengadaan Multi-Kategori',
        'fokus' => 'Katalog ATK, perlengkapan kantor, elektronik kantor, furniture, dan peralatan teknik — dari permintaan, penawaran, hingga QC sebelum pengiriman.',
        'skills' => ['Katalog & spesifikasi', 'Quotation resmi', 'QC & serah terima', 'Kemitraan vendor'],
    ],
    [
        'icon'  => 'shirt',
        'unit'  => 'Unit Konveksi & Tekstil',
        'role'  => 'Produksi Pakaian Jadi',
        'fokus' => 'Konsultasi bahan, sampling yang disetujui dulu, produksi per batch dengan QC, hingga distribusi per unit — KBLI 14111 berjalan di sini.',
        'skills' => ['Pemilihan kain', 'Sampling & mockup', 'Produksi per batch', 'Sablon & bordir'],
    ],
    [
        'icon'  => 'truck',
        'unit'  => 'Unit Transportasi & Armada',
        'role'  => 'Angkutan Barang & Rental',
        'fokus' => 'Jadwal distribusi pengadaan, angkutan barang, serta penyewaan mobil operasional, pickup, dan truk dengan/tanpa pengemudi (KBLI 52311).',
        'skills' => ['Rute & jadwal', 'Armada terawat', 'Pengemudi berpengalaman', 'Kontrak tertulis'],
    ],
    [
        'icon'  => 'gear',
        'unit'  => 'Unit Keuangan & Administrasi',
        'role'  => 'Dokumentasi Siap Audit',
        'fokus' => 'Keuangan, faktur, penagihan, dan arsip dokumen pengadaan yang tertib — dukungan administrasi untuk klien instansi dan korporasi.',
        'skills' => ['Faktur & penagihan', 'Arsip pengadaan', 'Laporan berkala', 'Kepatuhan administrasi'],
    ],
];

$baseUrl   = '';
$pageTitle = 'Pimpinan & Manajemen — PT. Naharani Mandala Niaga';
$pageDesc  = 'Struktur pimpinan PT. Naharani Mandala Niaga: Komisaris Nani Yuningsih, Direktur Utama Na Hari Andazani, Manager Operasional Ramayandi, Manager Keuangan & Admin Yadi Edi Sunandar, serta Senior Konsultan Manajemen Bisnis dan Perizinan Gugun Gunara.';
$jsonLd    = [
    [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pimpinan & Manajemen'],
        ],
    ],
];

require dirname(__DIR__) . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Pimpinan &amp; Manajemen: <span class="grad-text">Satu Struktur, Satu Arah</span>';
$heroLead  = 'Komisaris, Direktur Utama, dan manajer yang menjalankan tiga pilar bisnis setiap hari — didampingi senior konsultan manajemen bisnis dan perizinan untuk legalitas serta arah strategis.';
require dirname(__DIR__) . '/includes/page-hero.php';
?>

<?php
// v3.0.7d — DIAGNOSTIK RUNTIME (SEMENTARA — hapus setelah kasus foto tuntas).
// Mencetak komentar HTML "NMN-DIAG" berisi kondisi nyata di server:
// versi PHP, docroot, open_basedir, status OPcache, dan hasil is_file()
// untuk tiap foto. Kalau komentar ini TIDAK muncul di view-source,
// berarti halaman yang tersaji bukan dari berkas di disk (cache/OPcache).
if (empty($GLOBALS['NMN_DIAG_FOTO'])) {
    $GLOBALS['NMN_DIAG_FOTO'] = true;
    $__diagFoto = [];
    foreach ($pimpinan as $__p) {
        $__f   = (string) ($__p['foto'] ?? '');
        if ($__f === '') {
            $__diagFoto[] = '(entri tanpa key foto)';
            continue;
        }
        $__cek = asset_file($__f);
        $__diagFoto[] = $__f . ' => ' . $__cek
            . ' => is_file=' . (is_file($__cek) ? 'YA' : 'TIDAK')
            . ', perms=' . (is_file($__cek) ? substr(sprintf('%o', fileperms($__cek)), -4) : '-');
    }
    echo "\n<!-- NMN-DIAG v3.0.7d @ " . date('Y-m-d H:i:s')
        . "\nphp=" . PHP_VERSION
        . "\nscript=" . ($_SERVER['SCRIPT_FILENAME'] ?? '(kosong)')
        . "\ndocroot=" . ($_SERVER['DOCUMENT_ROOT'] ?? '(kosong)')
        . "\ndir_pages=" . __DIR__
        . "\nbase_aset=" . dirname(__DIR__)
        . "\nopen_basedir=" . ((string) (ini_get('open_basedir') ?: '(kosong)'))
        . "\nini_loaded=" . (php_ini_loaded_file() ?: '(kosong)')
        . "\nopcache: enable=" . ((string) (ini_get('opcache.enable') ?: '0'))
        . ', validate_timestamps=' . ((string) (ini_get('opcache.validate_timestamps') ?: '(tidak terbaca)'))
        . ', revalidate_freq=' . ((string) (ini_get('opcache.revalidate_freq') ?: '(tidak terbaca)'))
        . "\n" . implode("\n", $__diagFoto) . "\n-->";
}
?>

<section class="section section--tight">
  <div class="container">

    <!-- ── Struktur pimpinan ── -->
    <div class="people">
      <?php foreach ($pimpinan as $i => $p): ?>
        <article class="card person-card<?= !empty($p['konsultan']) ? ' person-card--konsultan' : '' ?>" data-reveal style="--d: <?= $i * 70 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <?php $fotoRel = (string) ($p['foto'] ?? ''); ?>
          <?php if ($fotoRel !== '' && is_file(asset_file($fotoRel))): ?>
            <img class="person-card__foto" src="<?= e(asset($fotoRel)) ?>" alt="Foto <?= e($p['sapaan']) ?>" width="96" height="96" loading="lazy">
          <?php else: ?>
            <span class="person-card__ava person-card__ava--empty" role="img" aria-label="Slot foto <?= e($p['sapaan']) ?> — foto menyusul">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 8h3.2L9 5.4h6L16.8 8H20a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z"/><circle cx="12" cy="13.2" r="3.2"/></svg>
              <small>Foto menyusul</small>
            </span>
          <?php endif; ?>
          <span class="badge badge--gold person-card__jabatan"><?= e($p['jabatan']) ?></span>
          <h3 class="card__title"><?= e($p['sapaan']) ?></h3>
          <p class="card__desc"><?= e($p['bio']) ?></p>
          <ul class="card__points">
            <?php foreach ($p['fokus'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
          </ul>
          <?php if (!empty($p['mitra'])): ?>
            <div class="person-card__mitra">
              <p class="person-card__mitra-label">Jaringan Konsultan</p>
              <?php foreach ($p['mitra'] as $m): ?>
                <a href="<?= e($m['url']) ?>" target="_blank" rel="noopener"><?= e($m['label']) ?> <span><?= e($m['domain']) ?> ↗</span></a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>

    <?php require dirname(__DIR__) . '/includes/bagan-organisasi.php'; ?>

    <!-- ── Unit kompetensi ── -->
    <header class="section__head" style="margin-top: clamp(48px, 7vw, 80px);" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Struktur Kerja</p>
      <h2 class="section__title">Empat Unit <span class="grad-text">Pengeksekusi Harian</span></h2>
      <p class="section__lead">
        Pimpinan memegang arah; unit-unit ini memegang eksekusi harian — setiap pesanan berjalan
        melalui struktur yang sama, tanpa tugas yang hilang di antara vendor.
      </p>
    </header>

    <div class="cards cards--team">
      <?php foreach ($units as $i => $u): ?>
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
      <p>Empat unit ini bekerja mengikuti satu jadwal yang sama — mulai dari konsultasi pertama Anda.</p>
      <a class="btn btn--gold" href="/#kontak">Jadwalkan Konsultasi <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
