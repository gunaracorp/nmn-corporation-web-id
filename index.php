<?php
// v3.0.4 — alamat bersih: /index.php selalu tampil sebagai /
if (strtok((string) ($_SERVER['REQUEST_URI'] ?? ''), '?') === '/index.php') {
    header('Location: /', true, 301);
    exit;
}

/**
 * PT. NAHARANI MANDALA NIAGA — Halaman Utama v3.0 (onepager futuristik)
 * Shared hosting friendly: PHP 8.5 tanpa dependency eksternal.
 */

require __DIR__ . '/includes/functions.php';

// Status form (POST-Redirect-GET)
$statusMap = ['sukses' => 'Permintaan Anda berhasil terkirim. Tim kami akan menghubungi Anda segera — komitmen respons ≤ 1×24 jam kerja.', 'gagal' => 'Maaf, pengiriman gagal. Silakan coba lagi atau hubungi kami melalui kontak di samping.'];
$formStatus = $statusMap[$_GET['status'] ?? ''] ?? null;

$pageTitle = cfg('brand.name') . ' — Pengadaan, Konveksi & Logistik';
$pageDesc  = (string) cfg('brand.description');
$isHome    = true;

// Pratinjau 3 artikel terbaru untuk seksi blog di beranda
$blogPrev = require __DIR__ . '/includes/content-blog.php';
usort($blogPrev, fn(array $x, array $y): int => strcmp($y['date'], $x['date']));
$blogPrev = array_slice($blogPrev, 0, 3);

// Data terstruktur FAQPage + Layanan (SEO)
$faqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach (cfg('faq', []) as $f) {
    $faqLd['mainEntity'][] = [
        '@type' => 'Question',
        'name'  => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ];
}
$svcLd = ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => []];
$pos   = 1;
foreach (cfg('services', []) as $s) {
    $svcLd['itemListElement'][] = [
        '@type'    => 'ListItem',
        'position' => $pos++,
        'item'     => [
            '@type'       => 'Service',
            'name'        => $s['title'],
            'description' => $s['desc'],
            'provider'    => ['@type' => 'Organization', 'name' => cfg('brand.legal')],
        ],
    ];
}
$jsonLd = [$faqLd, $svcLd];

require __DIR__ . '/includes/header.php';
?>

<!-- ══════════════ HERO ══════════════ -->
<section class="hero" id="beranda">
  <div class="container hero__wrap">

    <!-- v3: tanpa data-reveal — koreografi masuk dijalankan murni oleh CSS -->
    <div class="hero__copy">
      <p class="eyebrow">
        <span class="eyebrow__dot"></span>
        <?= e(cfg('brand.legal')) ?> · Bandung — Indonesia
      </p>

      <h1 class="hero__title">
        <span class="tline"><span class="tline__in">Pengadaan, Konveksi</span></span>
        <span class="tline"><span class="tline__in">&amp; Logistik Bisnis Anda,</span></span>
        <span class="tline"><span class="tline__in"><span class="grad-text">Selesai di Satu Pintu</span><span class="cursor">_</span></span></span>
      </h1>

      <p class="hero__lead">
        PT. Naharani Mandala Niaga mengintegrasikan
        <span class="rotator" data-words='["pengadaan ATK & perlengkapan kantor","peralatan teknik & safety","seragam & konveksi kustom","souvenir & merchandise","angkutan barang & distribusi","rental kendaraan & armada"]'>
          <span class="rotator__word">pengadaan ATK & perlengkapan kantor</span>
        </span>
        ke dalam satu alur kerja — dari daftar kebutuhan Anda hingga barang diterima di lokasi.
      </p>

      <div class="hero__cta">
        <a class="btn btn--gold" href="#kontak">Minta Penawaran <span aria-hidden="true">→</span></a>
        <a class="btn btn--ghost" href="#layanan">Jelajahi Pilar Bisnis</a>
      </div>

      <ul class="hero__trust">
        <li><strong>Lengkap</strong> lintas kategori pengadaan</li>
        <li><strong>Tertib</strong> dokumentasi siap audit</li>
        <li><strong>Tepat</strong> jadwal yang bisa diandalkan</li>
      </ul>
    </div>

    <div class="hero__visual" aria-hidden="true">
      <div class="orbit-scene">
        <div class="orbit orbit--1"></div>
        <div class="orbit orbit--2"></div>
        <div class="orbit__core">
          <img src="<?= asset('/assets/img/logo-chip.png') ?>" alt="" width="220" height="116" class="orbit__logo" fetchpriority="high">
        </div>
        <span class="chip chip--a">KBLI 46902</span>
        <span class="chip chip--b">KBLI 14111</span>
        <span class="chip chip--c">KBLI 52311</span>
        <span class="chip chip--d">B2B · Instansi · Swasta</span>
        <div class="scanline"></div>
      </div>
    </div>
  </div>

  <a class="hero__scroll" href="#layanan" aria-label="Gulir ke pilar bisnis">
    <span></span>SCROLL
  </a>
</section>

<!-- ══════════════ TICKER ISTILAH ══════════════ -->
<div class="ticker" aria-hidden="true">
  <div class="ticker__track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <span>ATK</span><i>✦</i><span>KONVEKSI</span><i>✦</i><span>SERAGAM KERJA</span><i>✦</i><span>PERKAKAS</span><i>✦</i><span>POWER TOOLS</span><i>✦</i><span>SAFETY</span><i>✦</i><span>KAIN TEKSTIL</span><i>✦</i><span>SOUVENIR</span><i>✦</i><span>ANGKUTAN BARANG</span><i>✦</i><span>RENTAL TRUK</span><i>✦</i><span>PENGADAAN</span><i>✦</i><span>DISTRIBUSI</span><i>✦</i>
    <?php endfor; ?>
  </div>
</div>

<!-- ══════════════ PILAR BISNIS / LAYANAN ══════════════ -->
<section class="section" id="layanan">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Pilar Bisnis Kami</p>
      <h2 class="section__title">Enam Layanan di Balik <span class="grad-text">Tiga Pilar</span></h2>
      <p class="section__lead">
        Setiap layanan dapat dipesan terpisah — tetapi paling kuat digabung: pengadaan barang diantar
        angkutan kami ke lokasi Anda, seragam diproduksi lalu didistribusikan per unit, armada ditambah
        saat operasional memuncak.
      </p>
    </header>

    <div class="cards">
      <?php foreach (cfg('services', []) as $i => $s): ?>
        <article class="card" data-reveal data-tilt style="--d: <?= $i * 70 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <span class="card__num"><?= sprintf('%02d', $i + 1) ?></span>
          <span class="card__icon"><?= service_icon($s['icon']) ?></span>
          <h3 class="card__title"><?= e($s['title']) ?></h3>
          <p class="card__desc"><?= e($s['desc']) ?></p>
          <ul class="card__points">
            <?php foreach ($s['points'] as $p): ?>
              <li><?= e($p) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php if (!empty($s['brosur']) && is_file(__DIR__ . '/' . $s['brosur'])): ?>
            <a class="card__brochure" href="<?= e($s['brosur']) ?>" target="_blank" rel="noopener">Brosur PDF <span aria-hidden="true">↧</span></a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════ KATALOG PRODUK & JASA ══════════════ -->
<section class="section section--alt" id="katalog">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Katalog</p>
      <h2 class="section__title">Delapan Kategori <span class="grad-text">Produk &amp; Jasa</span></h2>
      <p class="section__lead">
        Dari kertas A4 sampai truk dengan pengemudi — katalog kami menjangkau hampir semua kebutuhan
        operasional harian perusahaan Anda.
      </p>
    </header>

    <div class="kt-grid">
      <?php foreach (cfg('katalog', []) as $i => $k): ?>
        <div class="kt-card" data-reveal style="--d: <?= $i * 55 ?>ms">
          <span class="kt-card__icon"><?= service_icon($k['icon']) ?></span>
          <h3 class="kt-card__title"><?= e($k['title']) ?></h3>
          <p class="kt-card__desc"><?= e($k['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="section__more">
      <a class="btn btn--ghost" href="#kontak">Minta Katalog Lengkap</a>
    </div>
  </div>
</section>

<!-- ══════════════ PROSES ══════════════ -->
<section class="section" id="proses">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Alur Kerja</p>
      <h2 class="section__title">Lima Tahap <span class="grad-text">Terstandar</span></h2>
      <p class="section__lead">
        Proses yang sama ketatnya untuk pesanan kecil maupun kontrak besar — karena satu serah terima
        yang kacau dapat mengganggu operasional Anda selama berhari-hari.
      </p>
    </header>

    <ol class="timeline">
      <?php foreach (cfg('process', []) as $i => $step): ?>
        <li class="timeline__item" data-reveal style="--d: <?= $i * 90 ?>ms">
          <div class="timeline__marker"><span><?= $i + 1 ?></span></div>
          <div class="timeline__body">
            <h3><?= e($step['title']) ?></h3>
            <p><?= e($step['desc']) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ══════════════ KEUNGGULAN + STATISTIK ══════════════ -->
<section class="section section--alt" id="keunggulan">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Mengapa NMN</p>
      <h2 class="section__title">Didampingi, <span class="grad-text">Bukan Ditinggalkan</span></h2>
      <p class="section__lead">
        Banyak pengadaan berakhir ribet karena pecah ke banyak vendor yang saling menunggu. Kami menutup
        celah itu dengan satu kanal komunikasi dan satu jadwal untuk semua.
      </p>
    </header>

    <div class="split">
      <div class="split__copy" data-reveal>
        <ul class="features">
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Satu Order, Banyak Kategori</h3>
            <p>ATK, peralatan teknik, konveksi, dan logistik berjalan dalam satu PO — Anda tidak menagih lima vendor lima kali.</p></div>
          </li>
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Dokumentasi Siap Audit</h3>
            <p>Quotation, surat jalan, faktur, dan berita acara serah terima lengkap — aman untuk instansi pemerintah maupun audit internal korporasi.</p></div>
          </li>
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Harga Mitra Langsung</h3>
            <p>Konsolidasi volume lintas kategori memberi daya tawar yang tidak dimiliki pembelian satu-per-satu.</p></div>
          </li>
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Alur yang Bisa Diprediksi</h3>
            <p>Jadwal terencana, konfirmasi sebelum kirim, dan evaluasi berkala — operasional Anda tidak disurprise.</p></div>
          </li>
        </ul>
      </div>

      <div class="split__panel" data-reveal data-reveal-delay="120">
        <div class="stats">
          <?php foreach (cfg('stats', []) as $st): ?>
            <div class="stat">
              <span class="stat__value"><span class="counter" data-target="<?= (int) $st['value'] ?>">0</span><?= e($st['suffix']) ?><?= $st['suffix'] === '' ? '<em>+</em>' : '' ?></span>
              <span class="stat__label"><?= e($st['label']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="quote">
          <p>&ldquo;Pengadaan yang tertib bukan biaya — ia adalah waktu operasional yang tidak hilang.&rdquo;</p>
          <span>— Prinsip Kerja <?= e(cfg('brand.legal')) ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════ RUANG LINGKUP KBLI ══════════════ -->
<section class="section" id="legalitas">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Legalitas &amp; Ruang Lingkup</p>
      <h2 class="section__title">Sembilan KBLI, <span class="grad-text">Fondasi yang Tertulis</span></h2>
      <p class="section__lead">
        Ruang lingkup usaha kami tercatat resmi dalam dokumen pendirian perusahaan — fondasi legal yang
        menenangkan instansi, perbankan, dan mitra yang bekerja dengan kami.
      </p>
    </header>

    <div class="kbli-grid">
      <?php foreach (cfg('kbli', []) as $i => $k): ?>
        <div class="kbli-card" data-reveal style="--d: <?= $i * 40 ?>ms">
          <span class="kbli-card__cat kbli-card__cat--<?= e(mb_strtolower($k['cat'])) ?>"><?= e($k['cat']) ?></span>
          <span class="kbli-card__kode"><?= e($k['kode']) ?></span>
          <p class="kbli-card__nama"><?= e($k['nama']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <p class="kbli-note" data-reveal>
      Klasifikasi mengikuti <strong>KBLI 2020</strong> pada dokumen pendirian perusahaan — dapat diverifikasi
      melalui salinan dokumen legal yang kami berikan saat proses kerja sama.
    </p>

    <aside class="izin-mitra" data-reveal>
      <div class="izin-mitra__body">
        <p class="izin-mitra__title">Pengurusan Perizinan &amp; Legalitas Usaha</p>
        <p class="izin-mitra__desc">
          Kebutuhan izin dan legalitas klien kami dampingi bersama
          <strong>Gugun Gunara</strong> — Senior Konsultan Manajemen Bisnis dan Perizinan —
          melalui jaringan konsultan perusahaannya:
        </p>
        <div class="izin-mitra__links">
          <a href="https://topkonsultan.web.id" target="_blank" rel="noopener">Top Konsultan <span>topkonsultan.web.id ↗</span></a>
          <a href="https://www.pusatperizinan.com" target="_blank" rel="noopener">Pusat Perizinan <span>pusatperizinan.com ↗</span></a>
          <a href="https://digiman.id" target="_blank" rel="noopener">Digiman <span>digiman.id ↗</span></a>
        </div>
      </div>
      <a class="btn btn--ghost btn--sm izin-mitra__cta" href="/tim/">Lihat Struktur &amp; Konsultan →</a>
    </aside>
  </div>
</section>

<!-- ══════════════ STRUKTUR ORGANISASI (ISO 9001:2015) ══════════════ -->
<section class="section" id="struktur-organisasi">
  <div class="container">
<?php require __DIR__ . '/includes/bagan-organisasi.php'; ?>
  </div>
</section>

<!-- ══════════════ TESTIMONI ══════════════ -->
<?php $testimoni = require __DIR__ . '/includes/content-testimoni.php'; ?>
<section class="section section--alt" id="testimoni">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Kata Klien</p>
      <h2 class="section__title">Dari Meja <span class="grad-text">Klien Kami</span></h2>
      <p class="section__lead">
        Slot testimoni sudah terpasang dan siap tampil — ulasan klien nyata akan dipublikasikan
        setelah izin tertulisnya kami terima, bukan kutipan yang dibuat-buat.
      </p>
    </header>

    <div class="tst">
      <?php foreach ($testimoni as $i => $tst): ?>
        <?php
            $kata = preg_split('/\s+/', trim((string) $tst['nama']));
            $init = strtoupper(mb_substr($kata[0] ?? '', 0, 1)) . strtoupper(mb_substr($kata[1] ?? '', 0, 1));
        ?>
        <figure class="tst__card" data-reveal style="--d: <?= $i * 80 ?>ms">
          <span class="tst__quote-mark" aria-hidden="true">&rdquo;</span>
          <blockquote class="tst__isi"><?= e($tst['isi']) ?></blockquote>
          <figcaption class="tst__who">
            <span class="tst__ava" aria-hidden="true"><?= e($init) ?></span>
            <span class="tst__ident">
              <span class="tst__nama"><?= e($tst['nama']) ?></span>
              <span class="tst__per"><?= e($tst['perusahaan']) ?> · <?= e($tst['bidang']) ?></span>
            </span>
            <?php if (!empty($tst['contoh'])): ?><span class="badge badge--flag">Slot Menunggu Ulasan</span><?php endif; ?>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════ FAQ ══════════════ -->
<section class="section" id="faq">
  <div class="container container--narrow">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Tanya Jawab</p>
      <h2 class="section__title">Yang Sering <span class="grad-text">Ditanyakan</span></h2>
    </header>

    <?php $faqList = cfg('faq', []); $faqPertama = array_first($faqList); /* PHP 8.5 */ ?>
    <div class="faq" data-reveal>
      <?php foreach ($faqList as $i => $f): ?>
        <details class="faq__item" <?= $f === $faqPertama ? 'open' : '' ?>>
          <summary><span class="faq__qmark">0<?= $i + 1 ?></span><?= e($f['q']) ?><span class="faq__chevron" aria-hidden="true"></span></summary>
          <div class="faq__a"><p><?= e($f['a']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════ BLOG PREVIEW ══════════════ -->
<section class="section section--alt" id="blog">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Insight &amp; Panduan</p>
      <h2 class="section__title">Blog <span class="grad-text">Terbaru</span></h2>
      <p class="section__lead">
        Panduan praktis pengadaan, konveksi, dan logistik — ditulis dari lapangan, bukan dari daftar isi.
      </p>
    </header>

    <div class="cards cards--blog">
      <?php foreach ($blogPrev as $i => $bp): ?>
        <article class="card card--post" data-reveal data-tilt style="--d: <?= $i * 70 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <div class="card__meta">
            <span class="badge badge--gold"><?= e($bp['category']) ?></span>
            <time datetime="<?= e($bp['date']) ?>"><?= e(tgl_id($bp['date'])) ?></time>
          </div>
          <h3 class="card__title"><a href="/artikel/<?= rawurlencode($bp['slug']) ?>/"><?= e($bp['title']) ?></a></h3>
          <p class="card__desc"><?= e($bp['excerpt']) ?></p>
          <div class="card__foot">
            <span><?= e(minute_baca($bp)) ?> menit baca</span>
            <a class="link-gold" href="/artikel/<?= rawurlencode($bp['slug']) ?>/">Baca artikel →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="section__more">
      <a class="btn btn--ghost" href="/blog/">Lihat Semua Artikel</a>
    </div>
  </div>
</section>

<!-- ══════════════ PUSAT UNDUHAN (LEAD MAGNET) ══════════════ -->
<section class="section section--alt" id="unduhan">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Pusat Unduhan</p>
      <h2 class="section__title">Starter Kit <span class="grad-text">Pengadaan Anda</span></h2>
      <p class="section__lead">
        Materi gratis, tanpa registrasi — pakai untuk rapat pengadaan berikutnya
        atau serahkan ke tim pengadaan Anda sebagai rujukan bersama.
      </p>
    </header>

    <div class="unduh-grid">
      <?php foreach (cfg('downloads', []) as $i => $d): ?>
        <?php if (empty($d['file']) || !is_file(__DIR__ . '/' . $d['file'])) continue; ?>
        <article class="card unduh-card" data-reveal style="--d: <?= $i * 80 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <span class="badge badge--gold unduh-card__badge"><?= e($d['badge']) ?></span>
          <h3 class="card__title"><?= e($d['judul']) ?></h3>
          <p class="card__desc"><?= e($d['desc']) ?></p>
          <a class="btn btn--gold btn--sm unduh-card__cta" href="<?= e(asset($d['file'])) ?>" download>
            Unduh PDF <span aria-hidden="true">↧</span>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════ KONTAK ══════════════ -->
<section class="section section--contact" id="kontak">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Hubungi Kami</p>
      <h2 class="section__title">Mulai dari <span class="grad-text">Konsultasi Gratis</span></h2>
      <p class="section__lead">Ceritakan kebutuhan pengadaan, konveksi, atau transportasi Anda — penawaran resmi mengikuti maksimal 1×24 jam kerja.</p>
    </header>

    <div class="contact">

      <aside class="contact__info" data-reveal>
        <div class="contact__card">
          <h3>Head Office</h3>
          <address>
            <?php foreach (cfg('contact.address_lines', []) as $line): ?>
              <span><?= e($line) ?></span>
            <?php endforeach; ?>
          </address>
          <p class="contact__hours"><?= e(cfg('contact.office_hours', '')) ?></p>

          <div class="contact__links">
            <?php foreach (cfg('contact.whatsapp_list', []) as $wa): ?>
              <a class="btn btn--ghost btn--sm contact__wa" href="https://wa.me/<?= e($wa['nomor']) ?>" target="_blank" rel="noopener">
                WhatsApp <?= e($wa['tampil']) ?> <em><?= e($wa['label']) ?></em>
              </a>
            <?php endforeach; ?>
            <a class="btn btn--ghost btn--sm" href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode((string) cfg('contact.maps_query', '')) ?>" target="_blank" rel="noopener">Lihat Peta ↗</a>
          </div>

          <div class="contact__emails">
            <?php foreach (cfg('contact.emails', []) as $em): ?>
              <p>
                <span class="contact__email-label"><?= e($em['label']) ?></span>
                <a href="mailto:<?= e($em['alamat']) ?>"><?= e($em['alamat']) ?></a>
              </p>
            <?php endforeach; ?>
          </div>

          <p class="contact__note">Melayani instansi pemerintah, korporasi &amp; UMKM · Pengiriman dapat dijadwalkan.</p>
        </div>
      </aside>

      <form class="contact__form" id="contactForm" method="post" action="/proses-kontak.php" data-reveal data-reveal-delay="120" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

        <?php if ($formStatus): ?>
          <p class="form-status form-status--<?= e(array_search($formStatus, $statusMap, true)) ?>" role="status"><?= e($formStatus) ?></p>
        <?php endif; ?>

        <div class="field-grid">
          <label class="field">
            <span>Nama Lengkap <b>*</b></span>
            <input type="text" name="nama" required maxlength="100" placeholder="Nama Anda" autocomplete="name">
          </label>
          <label class="field">
            <span>WhatsApp / Telepon <b>*</b></span>
            <input type="tel" name="telepon" required maxlength="25" placeholder="08xx xxxx xxxx" autocomplete="tel">
          </label>
        </div>

        <label class="field">
          <span>Email</span>
          <input type="email" name="email" maxlength="120" placeholder="nama@perusahaan.com" autocomplete="email">
        </label>

        <label class="field">
          <span>Pilar Bisnis yang Dibutuhkan <b>*</b></span>
          <select name="layanan" required>
            <option value="" disabled selected>Pilih layanan…</option>
            <?php foreach (cfg('services', []) as $s): ?>
              <option value="<?= e($s['title']) ?>"><?= e($s['title']) ?></option>
            <?php endforeach; ?>
            <option value="Belum Yakin / Perlu Diskusi">Belum Yakin / Perlu Diskusi</option>
          </select>
        </label>

        <label class="field">
          <span>Ceritakan Kebutuhan Anda <b>*</b></span>
          <textarea name="pesan" required maxlength="2000" rows="5" placeholder="Contoh: Kami butuh 250 pcs seragam kerja bordir logo untuk tim lapangan, distribusi per unit…"></textarea>
        </label>

        <button class="btn btn--gold btn--block" type="submit" id="submitBtn">
          Kirim Permintaan Penawaran <span aria-hidden="true">→</span>
        </button>
        <p class="contact__privacy">Data Anda digunakan hanya untuk keperluan penawaran dan tidak dibagikan ke pihak lain.</p>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
