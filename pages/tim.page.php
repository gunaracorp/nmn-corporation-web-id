<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Pimpinan & Manajemen (v3.1.1)
 * v3.1.1: PENGAMAN VERSI — halaman /tim/ tidak boleh mati karena
 * functions.php server masih versi lama (sebelum v3.0.6, belum punya
 * helper asset_file()). Bila helper tidak ada, disediakan definisi
 * lokal setara; bila data/include wajib tidak ada, halaman tetap
 * berjalan (degradasi anggun), tidak lagi fatal error.
 * v3.1.0: blok kartu pimpinan KEMBALI ditampilkan — berfoto penuh dari
 * assets/img/tim/ (foto yang sama dengan Bagan Struktur Organisasi):
 *   nani.jpg · na.jpg · ramayandi.jpg · yadi.jpg · gugun.jpg
 * Bila foto gagal dimuat, otomatis tampil monogram inisial emas (onerror).
 * Slot placeholder kamera/slot kosong TIDAK ADA lagi. Data kartu: includes/content-tim.php.
 * Urutan halaman: kartu pimpinan → bagan organisasi ISO 9001:2015 →
 * empat unit kompetensi → CTA.
 * WAJIB: upload bersama includes/functions.php (v3.0.6+) agar foto
 * tampil penuh di /tim/, /blog/, dan halaman sub-folder lainnya.
 */

require dirname(__DIR__) . '/includes/functions.php';

// ── Pengaman versi (v3.1.1): functions.php lama belum punya asset_file() ──
if (!function_exists('asset_file')) {
    function asset_file(string $path): string
    {
        return dirname(__DIR__) . '/' . ltrim($path, '/');
    }
}

$pimpinan = []; // v3.1.1: data hilang → kartu kosong, halaman tetap hidup
$__timData = dirname(__DIR__) . '/includes/content-tim.php';
if (is_file($__timData)) {
    $pimpinan = require $__timData;
}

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
        'skills' => ['Faktur & penagihan', 'Administrasi pengadaan', 'Laporan berkala', 'Kepatuhan administrasi'],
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

<section class="section section--tight">
  <div class="container">

    <!-- ── Struktur pimpinan (v3.1.0 — berfoto penuh) ── -->
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Struktur Pimpinan</p>
      <h2 class="section__title">Lima Orang di Balik <span class="grad-text">Setiap Pesanan</span></h2>
      <p class="section__lead">
        Susunan pimpinan PT. Naharani Mandala Niaga — pengawasan, eksekusi harian,
        dan pendampingan perizinan dalam satu tim yang sama.
      </p>
    </header>

    <div class="people">
      <?php foreach ($pimpinan as $i => $p): ?>
        <article class="card person-card<?= !empty($p['konsultan']) ? ' person-card--konsultan' : '' ?>" data-reveal style="--d: <?= $i * 70 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <?php $fotoRel = (string) ($p['foto'] ?? ''); $punyaFoto = $fotoRel !== '' && is_file(asset_file($fotoRel)); ?>
          <span class="person-card__ava" role="img" aria-label="Monogram inisial <?= e($p['sapaan']) ?>"<?= $punyaFoto ? ' hidden' : '' ?>><?= e($p['inisial']) ?></span>
          <?php if ($punyaFoto): ?>
            <img class="person-card__foto" src="<?= e(asset($fotoRel)) ?>" alt="Foto <?= e($p['sapaan']) ?>" width="84" height="84" loading="lazy"
              onerror="this.previousElementSibling.hidden=false;this.remove()">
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

    <?php if (is_file(dirname(__DIR__) . '/includes/bagan-organisasi.php')) {
        require dirname(__DIR__) . '/includes/bagan-organisasi.php';
    } ?>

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
