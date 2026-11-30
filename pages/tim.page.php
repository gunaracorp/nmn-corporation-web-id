<?php
/**
 * PT. NAHARANI MANDALA NIAGA
 * Pimpinan & Manajemen — v3.1.2
 *
 * v3.1.2 (audit atas edit manual):
 * - Pengaman asset_file() DIKEMBALIKAN: bila functions.php di server masih
 *   versi lama (sebelum v3.0.6, belum punya helper asset_file()), halaman
 *   TETAP HIDUP — bukan fatal error lagi.
 * - Guard is_file() untuk content-tim.php dan bagan-organisasi.php:
 *   data/include hilang → bagian itu kosong, halaman tidak mati.
 * - Perbaikan breadcrumb: page-hero.php menandai crumb TERAKHIR sebagai
 *   halaman saat ini (bukan tautan), jadi crumbs kini dua tingkat —
 *   "Beranda" (tautan ke /) + "Pimpinan & Manajemen" (posisi sekarang).
 *
 * v3.1.1 (tetap dipertahankan):
 * - Validasi data pimpinan dan unit agar tidak memunculkan warning.
 * - Foto pimpinan diperiksa sebelum ditampilkan (is_file).
 * - Monogram otomatis muncul jika foto gagal dimuat (onerror).
 * - Penanganan data fokus dan jaringan konsultan lebih aman.
 * - Struktur halaman dan desain tetap dipertahankan.
 *
 * WAJIB: upload bersama includes/functions.php (v3.0.6+) agar foto
 * tampil penuh di /tim/ dan halaman sub-folder lainnya.
 */

require_once dirname(__DIR__) . '/includes/functions.php';

// ── Pengaman versi (v3.1.2): functions.php lama belum punya asset_file() ──
// Tanpa blok ini, halaman /tim/ mati total bila functions.php server belum
// di-update. Dengan blok ini, definisi lokal setara dipakai secara otomatis.
if (!function_exists('asset_file')) {
    function asset_file(string $path): string
    {
        return dirname(__DIR__) . '/' . ltrim($path, '/');
    }
}

/*
|--------------------------------------------------------------------------
| DATA PIMPINAN
|--------------------------------------------------------------------------
*/

$pimpinan = []; // v3.1.1: data hilang → kartu kosong, halaman tetap hidup

$__timData = dirname(__DIR__) . '/includes/content-tim.php';
if (is_file($__timData)) {
    $dataPimpinan = require $__timData;

    $pimpinan = is_array($dataPimpinan)
        ? $dataPimpinan
        : [];
}

/*
|--------------------------------------------------------------------------
| UNIT KOMPETENSI
|--------------------------------------------------------------------------
*/

$units = [
    [
        'icon'   => 'atk',
        'unit'   => 'Unit Pengadaan & Perdagangan',
        'role'   => 'Pengadaan Multi-Kategori',
        'fokus'  => 'Katalog ATK, perlengkapan kantor, elektronik kantor, furniture, dan peralatan teknik — dari permintaan, penawaran, hingga QC sebelum pengiriman.',
        'skills' => [
            'Katalog & spesifikasi',
            'Quotation resmi',
            'QC & serah terima',
            'Kemitraan vendor',
        ],
    ],
    [
        'icon'   => 'shirt',
        'unit'   => 'Unit Konveksi & Tekstil',
        'role'   => 'Produksi Pakaian Jadi',
        'fokus'  => 'Konsultasi bahan, sampling yang disetujui dulu, produksi per batch dengan QC, hingga distribusi per unit — KBLI 14111 berjalan di sini.',
        'skills' => [
            'Pemilihan kain',
            'Sampling & mockup',
            'Produksi per batch',
            'Sablon & bordir',
        ],
    ],
    [
        'icon'   => 'truck',
        'unit'   => 'Unit Transportasi & Armada',
        'role'   => 'Angkutan Barang & Rental',
        'fokus'  => 'Jadwal distribusi pengadaan, angkutan barang, serta penyewaan mobil operasional, pickup, dan truk dengan/tanpa pengemudi (KBLI 52311).',
        'skills' => [
            'Rute & jadwal',
            'Armada terawat',
            'Pengemudi berpengalaman',
            'Kontrak tertulis',
        ],
    ],
    [
        'icon'   => 'gear',
        'unit'   => 'Unit Keuangan & Administrasi',
        'role'   => 'Dokumentasi Siap Audit',
        'fokus'  => 'Keuangan, faktur, penagihan, dan arsip dokumen pengadaan yang tertib — dukungan administrasi untuk klien instansi dan korporasi.',
        'skills' => [
            'Faktur & penagihan',
            'Administrasi pengadaan',
            'Laporan berkala',
            'Kepatuhan administrasi',
        ],
    ],
];

/*
|--------------------------------------------------------------------------
| SEO DAN METADATA HALAMAN
|--------------------------------------------------------------------------
*/

$baseUrl = '';

$pageTitle = 'Pimpinan & Manajemen — PT. Naharani Mandala Niaga';

$pageDesc = 'Struktur pimpinan PT. Naharani Mandala Niaga: Komisaris Nani Yuningsih, Direktur Utama Na Hari Andazani, Manager Operasional Ramayandi, Manager Keuangan & Admin Yadi Edi Sunandar, serta Senior Konsultan Manajemen Bisnis dan Perizinan Gugun Gunara.';

$domainPerusahaan = 'https://nmncorporation.web.id';

$jsonLd = [
    [
        '@context' => 'https://schema.org',
        '@type'    => 'BreadcrumbList',

        'itemListElement' => [
            [
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Beranda',
                'item'     => $domainPerusahaan . '/',
            ],
            [
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Pimpinan & Manajemen',
            ],
        ],
    ],
];

/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

require dirname(__DIR__) . '/includes/header.php';

/*
|--------------------------------------------------------------------------
| HERO
|--------------------------------------------------------------------------
*/

// v3.1.2: crumb TERAKHIR dirender page-hero sebagai "posisi sekarang"
// (bukan tautan), maka urutannya: Beranda (tautan) → Pimpinan & Manajemen.
$crumbs = [
    [
        'label' => 'Beranda',
        'href'  => '/',
    ],
    [
        'label' => 'Pimpinan & Manajemen',
    ],
];

$heroTitle = 'Pimpinan &amp; Manajemen: <span class="grad-text">Satu Struktur, Satu Arah</span>';

$heroLead = 'Komisaris, Direktur Utama, dan manajer yang menjalankan tiga pilar bisnis setiap hari — didampingi senior konsultan manajemen bisnis dan perizinan untuk legalitas serta arah strategis.';

require dirname(__DIR__) . '/includes/page-hero.php';

?>

<section class="section section--tight">
  <div class="container">

    <!-- =====================================================
         STRUKTUR PIMPINAN
    ====================================================== -->

    <header class="section__head" data-reveal>

      <p class="eyebrow">
        <span class="eyebrow__dot"></span>
        Struktur Pimpinan
      </p>

      <h2 class="section__title">
        Lima Orang di Balik
        <span class="grad-text">Setiap Pesanan</span>
      </h2>

      <p class="section__lead">
        Susunan pimpinan PT. Naharani Mandala Niaga —
        pengawasan, eksekusi harian, dan pendampingan perizinan
        dalam satu tim yang sama.
      </p>

    </header>


    <!-- =====================================================
         KARTU PIMPINAN
    ====================================================== -->

    <div class="people">

      <?php foreach ($pimpinan as $i => $p): ?>

        <?php
        // Pastikan setiap data pimpinan berbentuk array.
        if (!is_array($p)) {
            continue;
        }

        // Data dasar pimpinan.
        $sapaan = (string) ($p['sapaan'] ?? '');
        $inisial = (string) ($p['inisial'] ?? '?');
        $jabatan = (string) ($p['jabatan'] ?? '');
        $bio = (string) ($p['bio'] ?? '');

        // Data fokus pekerjaan.
        $fokusPimpinan = (
            isset($p['fokus']) && is_array($p['fokus'])
        ) ? $p['fokus'] : [];

        // Data foto pimpinan.
        $fotoRel = trim((string) ($p['foto'] ?? ''));

        $fotoPath = $fotoRel !== ''
            ? asset_file($fotoRel)
            : '';

        $punyaFoto = (
            is_string($fotoPath)
            && $fotoPath !== ''
            && is_file($fotoPath)
        );

        // Data konsultan dan jaringan mitra.
        $mitra = (
            isset($p['mitra']) && is_array($p['mitra'])
        ) ? $p['mitra'] : [];

        $kelasKonsultan = !empty($p['konsultan'])
            ? ' person-card--konsultan'
            : '';
        ?>

        <article
          class="card person-card<?= $kelasKonsultan ?>"
          data-reveal
          style="--d: <?= (int) $i * 70 ?>ms"
        >

          <div class="card__glow" aria-hidden="true"></div>


          <!-- MONOGRAM FALLBACK -->

          <span
            class="person-card__ava"
            role="img"
            aria-label="Monogram inisial <?= e($sapaan) ?>"
            <?= $punyaFoto ? 'hidden' : '' ?>
          ><?= e($inisial) ?></span>


          <!-- FOTO PIMPINAN -->

          <?php if ($punyaFoto): ?>

            <img
              class="person-card__foto"
              src="<?= e(asset($fotoRel)) ?>"
              alt="Foto <?= e($sapaan) ?>"
              width="84"
              height="84"
              loading="lazy"
              onerror="const fallback=this.previousElementSibling;if(fallback){fallback.hidden=false;}this.remove();"
            >

          <?php endif; ?>


          <!-- JABATAN -->

          <span class="badge badge--gold person-card__jabatan">
            <?= e($jabatan) ?>
          </span>


          <!-- NAMA -->

          <h3 class="card__title">
            <?= e($sapaan) ?>
          </h3>


          <!-- BIOGRAFI -->

          <p class="card__desc">
            <?= e($bio) ?>
          </p>


          <!-- FOKUS PEKERJAAN -->

          <?php if (!empty($fokusPimpinan)): ?>

            <ul class="card__points">

              <?php foreach ($fokusPimpinan as $f): ?>

                <?php if (!is_scalar($f)) continue; ?>

                <li><?= e((string) $f) ?></li>

              <?php endforeach; ?>

            </ul>

          <?php endif; ?>


          <!-- JARINGAN KONSULTAN -->

          <?php if (!empty($mitra)): ?>

            <div class="person-card__mitra">

              <p class="person-card__mitra-label">
                Jaringan Konsultan
              </p>

              <?php foreach ($mitra as $m): ?>

                <?php
                if (!is_array($m)) {
                    continue;
                }

                $mitraUrl = (string) ($m['url'] ?? '');
                $mitraLabel = (string) ($m['label'] ?? '');
                $mitraDomain = (string) ($m['domain'] ?? '');

                if ($mitraUrl === '' || $mitraLabel === '') {
                    continue;
                }
                ?>

                <a
                  href="<?= e($mitraUrl) ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <?= e($mitraLabel) ?>

                  <?php if ($mitraDomain !== ''): ?>
                    <span>
                      <?= e($mitraDomain) ?> ↗
                    </span>
                  <?php endif; ?>

                </a>

              <?php endforeach; ?>

            </div>

          <?php endif; ?>

        </article>

      <?php endforeach; ?>

    </div>


    <!-- =====================================================
         BAGAN STRUKTUR ORGANISASI
    ====================================================== -->

    <?php if (is_file(dirname(__DIR__) . '/includes/bagan-organisasi.php')) {
        require dirname(__DIR__) . '/includes/bagan-organisasi.php';
    } ?>


    <!-- =====================================================
         UNIT KOMPETENSI
    ====================================================== -->

    <header
      class="section__head"
      style="margin-top: clamp(48px, 7vw, 80px);"
      data-reveal
    >

      <p class="eyebrow">
        <span class="eyebrow__dot"></span>
        Struktur Kerja
      </p>

      <h2 class="section__title">
        Empat Unit
        <span class="grad-text">Pengeksekusi Harian</span>
      </h2>

      <p class="section__lead">
        Pimpinan memegang arah; unit-unit ini memegang eksekusi
        harian — setiap pesanan berjalan melalui struktur yang sama,
        tanpa tugas yang hilang di antara vendor.
      </p>

    </header>


    <!-- =====================================================
         KARTU UNIT KERJA
    ====================================================== -->

    <div class="cards cards--team">

      <?php foreach ($units as $i => $u): ?>

        <article
          class="card team-card"
          data-reveal
          style="--d: <?= (int) $i * 60 ?>ms"
        >

          <div class="card__glow" aria-hidden="true"></div>


          <!-- IKON -->

          <span class="card__icon">
            <?= service_icon($u['icon']) ?>
          </span>


          <!-- ROLE -->

          <span class="badge badge--gold team-card__role">
            <?= e($u['role']) ?>
          </span>


          <!-- NAMA UNIT -->

          <h3 class="card__title">
            <?= e($u['unit']) ?>
          </h3>


          <!-- DESKRIPSI -->

          <p class="card__desc">
            <?= e($u['fokus']) ?>
          </p>


          <!-- KOMPETENSI -->

          <ul class="card__points">

            <?php foreach ($u['skills'] as $skill): ?>

              <li><?= e($skill) ?></li>

            <?php endforeach; ?>

          </ul>

        </article>

      <?php endforeach; ?>

    </div>


    <!-- =====================================================
         CALL TO ACTION
    ====================================================== -->

    <div class="cta-strip" data-reveal>

      <p>
        Empat unit ini bekerja mengikuti satu jadwal yang sama —
        mulai dari konsultasi pertama Anda.
      </p>

      <a class="btn btn--gold" href="/#kontak">
        Jadwalkan Konsultasi
        <span aria-hidden="true">→</span>
      </a>

    </div>

  </div>
</section>


<?php

/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
*/

require dirname(__DIR__) . '/includes/footer.php';

?>
