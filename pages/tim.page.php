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

<section class="section section--tight">
  <div class="container">

    <!-- ── Struktur pimpinan ── -->
    <div class="people">
      <?php foreach ($pimpinan as $i => $p): ?>
        <article class="card person-card<?= !empty($p['konsultan']) ? ' person-card--konsultan' : '' ?>" data-reveal style="--d: <?= $i * 70 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <?php $fotoRel = (string) ($p['foto'] ?? ''); ?>
          <?php if ($fotoRel !== '' && is_file(__DIR__ . '/' . $fotoRel)): ?>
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

    <!-- ── Bagan struktur organisasi — selaras ISO 9001:2015 ── -->
    <?php
    // Divisi pelaksana: dipegang oleh BAGIAN (tanpa nama pribadi), mengikuti 4 unit kompetensi.
    $orgOperasional = [
        ['icon' => 'atk',     'nama' => 'Divisi Pengadaan & Perdagangan',   'skop' => 'ATK · elektronik kantor · furniture · teknik & safety'],
        ['icon' => 'shirt',   'nama' => 'Divisi Konveksi & Merchandise',    'skop' => 'Seragam · pakaian jadi · sablon & bordir'],
        ['icon' => 'truck',   'nama' => 'Divisi Logistik & Angkutan',       'skop' => 'Distribusi · angkutan barang · gudang'],
        ['icon' => 'car',     'nama' => 'Divisi Rental Armada',             'skop' => 'Mobil operasional · pickup · truk ± pengemudi'],
    ];
    $orgKeuangan = [
        ['icon' => 'desk',    'nama' => 'Divisi Keuangan & Penagihan',      'skop' => 'Quotation · faktur · penagihan tertib'],
        ['icon' => 'license', 'nama' => 'Divisi Administrasi & Dokumentasi', 'skop' => 'Arsip pengadaan · kepatuhan dokumen'],
    ];
    ?>
    <header class="section__head" style="margin-top: clamp(56px, 8vw, 88px);" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Struktur Organisasi</p>
      <h2 class="section__title">Bagan Struktur <span class="grad-text">Organisasi ISO 9001:2015</span></h2>
      <p class="section__lead">
        Siapa memimpin, siapa menjalankan, siapa mengawal mutu — dalam satu bagan.
        Tanggung jawab &amp; kewenangan setiap jabatan terdokumentasi (Pasal 5.3) dan diperiksa
        melalui audit mutu internal; divisi pelaksana dipegang oleh bagian, bukan bergantung pada satu orang.
      </p>
    </header>

    <div class="org__iso" data-reveal>
      <span class="org__iso-badge">ISO 9001:2015</span>
      <span class="org__iso-scope">Sistem Manajemen Mutu — <b>Pemimpin</b> (5) · <b>Perencanaan</b> (6) · <b>Dukungan</b> (7) · <b>Operasi</b> (8) · <b>Evaluasi Kinerja</b> (9) · <b>Perbaikan</b> (10)</span>
      <span class="org__pdca" role="img" aria-label="Siklus mutu PDCA" title="Siklus mutu PDCA"><span>P</span><span>D</span><span>C</span><span>A</span></span>
    </div>

    <div class="org" data-reveal>
      <!-- Tingkat 0–1: pengawasan · pimpinan puncak · penasehat -->
      <div class="org__row org__row--top">
        <div class="org__cell org__cell--side">
          <div class="org__node org__node--side">
            <img class="org__ava" src="<?= e(asset('assets/img/tim/nani.jpg')) ?>" alt="Foto Mrs. Nani Yuningsih" width="48" height="48" loading="lazy">
            <span class="org__role">Komisaris</span>
            <span class="org__name">Mrs. Nani Yuningsih</span>
            <span class="org__tag">Pengawasan strategis &amp; tata kelola</span>
          </div>
        </div>
        <div class="org__cell org__cell--root">
          <div class="org__node org__node--root">
            <img class="org__ava org__ava--lg" src="<?= e(asset('assets/img/tim/na.jpg')) ?>" alt="Foto Ms. Na Hari Andazani" width="58" height="58" loading="lazy">
            <span class="org__role">Direktur Utama</span>
            <span class="org__name">Ms. Na Hari Andazani</span>
            <span class="org__tag">Pimpinan puncak — Pasal 5.1 Kepemimpinan</span>
          </div>
        </div>
        <div class="org__cell org__cell--side">
          <div class="org__node org__node--side">
            <img class="org__ava" src="<?= e(asset('assets/img/tim/gugun.jpg')) ?>" alt="Foto Gugun Gunara" width="48" height="48" loading="lazy">
            <span class="org__role">Penasehat Strategis</span>
            <span class="org__name">Gugun Gunara</span>
            <span class="org__tag">Senior Konsultan — Manajemen Bisnis &amp; Perizinan</span>
          </div>
        </div>
      </div>
      <div class="org__bridge" aria-hidden="true"></div>
      <div class="org__stem" aria-hidden="true"></div>

      <!-- Tingkat 2: manajemen -->
      <div class="org__row org__row--mgr">
        <div class="org__cell org__cell--mgr">
          <div class="org__node">
            <img class="org__ava" src="<?= e(asset('assets/img/tim/ramayandi.jpg')) ?>" alt="Foto Mr. Ramayandi" width="48" height="48" loading="lazy">
            <span class="org__role">Manager Operasional</span>
            <span class="org__name">Mr. Ramayandi</span>
            <span class="org__tag">Pasal 5.3 — Tanggung jawab &amp; kewenangan</span>
          </div>
        </div>
        <div class="org__cell org__cell--mgr">
          <div class="org__node">
            <img class="org__ava" src="<?= e(asset('assets/img/tim/yadi.jpg')) ?>" alt="Foto Mr. Yadi Edi Sunandar" width="48" height="48" loading="lazy">
            <span class="org__role">Manager Keuangan &amp; Admin</span>
            <span class="org__name">Mr. Yadi Edi Sunandar</span>
            <span class="org__tag">Pasal 5.3 — Tanggung jawab &amp; kewenangan</span>
          </div>
        </div>
      </div>

      <!-- Tingkat 3: divisi pelaksana (bagian — tanpa nama pribadi) -->
      <div class="org__branches">
        <div class="org__branch" style="--n: 4;">
          <div class="org__leaves">
            <?php foreach ($orgOperasional as $d): ?>
              <div class="org__leaf">
                <div class="org__node org__node--leaf">
                  <span class="org__icon"><?= service_icon($d['icon']) ?></span>
                  <span class="org__role"><?= e($d['nama']) ?></span>
                  <span class="org__tag"><?= e($d['skop']) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="org__branch" style="--n: 2;">
          <div class="org__leaves">
            <?php foreach ($orgKeuangan as $d): ?>
              <div class="org__leaf">
                <div class="org__node org__node--leaf">
                  <span class="org__icon"><?= service_icon($d['icon']) ?></span>
                  <span class="org__role"><?= e($d['nama']) ?></span>
                  <span class="org__tag"><?= e($d['skop']) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Lintas fungsi: perwakilan manajemen mutu -->
      <div class="org__pmm-wrap">
        <div class="org__stem org__stem--dash" aria-hidden="true"></div>
        <div class="org__node org__node--pmm">
          <span class="org__icon"><?= service_icon('chart') ?></span>
          <span class="org__role">Perwakilan Manajemen Mutu (QMR)</span>
          <span class="org__tag">ISO 9001:2015 — Pasal 9.2 audit internal · Pasal 10 perbaikan · lintas divisi</span>
        </div>
      </div>

      <p class="org__legend">
        <span><i></i>Garis komando</span>
        <span class="is-dash"><i></i>Pengawasan / penasehat</span>
        <span class="is-dash"><b style="color: var(--sky-2); margin-right: .35rem;">ISO</b>Rujukan pasal SMM</span>
      </p>
    </div><!-- /.org -->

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
