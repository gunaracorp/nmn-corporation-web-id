<?php
/**
 * NMN CORPORATION — Halaman Utama (onepager futuristik)
 * Shared hosting friendly: PHP 8.0+ tanpa dependency eksternal.
 */

require __DIR__ . '/includes/functions.php';

// Status form (POST-Redirect-GET)
$statusMap = ['sukses' => 'Pesan Anda berhasil terkirim. Tim kami akan menghubungi Anda segera — komitmen respons ≤ 1×24 jam kerja.', 'gagal' => 'Maaf, pengiriman gagal. Silakan coba lagi atau hubungi kami melalui kontak di samping.'];
$formStatus = $statusMap[$_GET['status'] ?? ''] ?? null;

$pageTitle = cfg('brand.name') . ' — Perizinan, Tata Ruang & Lingkungan';
$pageDesc  = (string) cfg('brand.description');
$isHome    = true;

require __DIR__ . '/includes/header.php';
?>

<!-- ══════════════ HERO ══════════════ -->
<section class="hero" id="beranda">
  <div class="container hero__wrap">

    <div class="hero__copy" data-reveal>
      <p class="eyebrow">
        <span class="eyebrow__dot"></span>
        <?= e(cfg('brand.legal')) ?> · Bandung — Indonesia
      </p>

      <h1 class="hero__title">
        Legalitas Bisnis<br>
        <span class="grad-text">Berskala Nasional</span>,<br>
        Dimulai dari Sini<span class="cursor">_</span>
      </h1>

      <p class="hero__lead">
        NMN Corporation mengintegrasikan
        <span class="rotator" data-words='["perizinan berusaha","kesesuaian tata ruang","dokumen lingkungan","pemetaan GIS","kepatuhan usaha"]'>
          <span class="rotator__word">perizinan berusaha</span>
        </span>
        ke dalam satu alur kerja yang presisi — dari NIB di OSS-RBA hingga shapefile tapak di AMDALNET.
      </p>

      <div class="hero__cta">
        <a class="btn btn--gold" href="#kontak">Konsultasi Gratis <span aria-hidden="true">→</span></a>
        <a class="btn btn--ghost" href="#layanan">Jelajahi Layanan</a>
      </div>

      <ul class="hero__trust">
        <li><strong>Presisi</strong> data koordinat &amp; tapak</li>
        <li><strong>Tertib</strong> sesuai regulasi terkini</li>
        <li><strong>Transparan</strong> status terpantau</li>
      </ul>
    </div>

    <div class="hero__visual" data-reveal data-reveal-delay="120" aria-hidden="true">
      <div class="orbit-scene">
        <div class="orbit orbit--1"></div>
        <div class="orbit orbit--2"></div>
        <div class="orbit__core">
          <img src="/assets/img/logo-chip.png" alt="" width="220" height="176" class="orbit__logo">
        </div>
        <span class="chip chip--a">NIB · OSS-RBA</span>
        <span class="chip chip--b">SHP · WGS 84</span>
        <span class="chip chip--c">SPPL / AMDAL</span>
        <span class="chip chip--d">RTRW / RDTR</span>
        <div class="scanline"></div>
      </div>
    </div>
  </div>

  <a class="hero__scroll" href="#layanan" aria-label="Gulir ke layanan">
    <span></span>SCROLL
  </a>
</section>

<!-- ══════════════ TICKER ISTILAH ══════════════ -->
<div class="ticker" aria-hidden="true">
  <div class="ticker__track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <span>NIB</span><i>✦</i><span>OSS-RBA</span><i>✦</i><span>SPPL</span><i>✦</i><span>UKL-UPL</span><i>✦</i><span>AMDAL</span><i>✦</i><span>AMDALNET</span><i>✦</i><span>RTRW</span><i>✦</i><span>RDTR</span><i>✦</i><span>WGS 84</span><i>✦</i><span>SHAPEFILE</span><i>✦</i><span>TATA RUANG</span><i>✦</i><span>GIS</span><i>✦</i>
    <?php endfor; ?>
  </div>
</div>

<!-- ══════════════ LAYANAN ══════════════ -->
<section class="section" id="layanan">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Layanan Kami</p>
      <h2 class="section__title">Enam Pilar <span class="grad-text">Kepatuhan Usaha</span></h2>
      <p class="section__lead">
        Setiap layanan saling terhubung: tata ruang menentukan jalur perizinan, perizinan menentukan dokumen lingkungan,
        dan seluruhnya membutuhkan data pemetaan yang presisi.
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
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════ PROSES ══════════════ -->
<section class="section section--alt" id="proses">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Alur Kerja</p>
      <h2 class="section__title">Lima Tahap <span class="grad-text">Terstandar</span></h2>
      <p class="section__lead">
        Proses yang sama ketatnya untuk usaha kecil maupun korporasi — karena satu berkas yang keliru
        dapat menunda seluruh rencana bisnis Anda.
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
<section class="section" id="keunggulan">
  <div class="container">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Mengapa NMN</p>
      <h2 class="section__title">Didampingi, <span class="grad-text">Bukan Dibiarkan</span></h2>
      <p class="section__lead">
        Banyak dokumen berakhir mangkrak karena diajukan tanpa verifikasi. Kami menutup celah itu dengan
        pemeriksaan silang sebelum berkas menyentuh sistem resmi.
      </p>
    </header>

    <div class="split">
      <div class="split__copy" data-reveal>
        <ul class="features">
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Verifikasi Silang Data</h3>
            <p>Koordinat, tapak, dan atribut shapefile diperiksa berlapis sebelum pengunggahan — memangkas risiko penolakan di AMDALNET maupun instansi teknis.</p></div>
          </li>
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Satu Alur, Banyak Platform</h3>
            <p>OSS-RBA, AMDALNET, dan permohonan tata ruang dijalankan dalam satu peta jalan yang urut — Anda selalu tahu posisi berkas saat ini.</p></div>
          </li>
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Tim Multidisiplin</h3>
            <p>Perizinan, tata ruang, lingkungan, dan GIS berada dalam satu tim inti — tanpa komunikasi berpindah-pindah vendor.</p></div>
          </li>
          <li class="feature">
            <span class="feature__check">✓</span>
            <div><h3>Kepatuhan Jangka Panjang</h3>
            <p>Pekerjaan tidak berhenti saat izin terbit: kewajiban berkala dan perubahan regulasi kami pantau untuk Anda.</p></div>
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
          <p>&ldquo;Tertib administrasi bukan biaya — ia adalah izin untuk tumbuh tanpa gangguan.&rdquo;</p>
          <span>— Prinsip Kerja NMN Corporation</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════ FAQ ══════════════ -->
<section class="section section--alt" id="faq">
  <div class="container container--narrow">
    <header class="section__head" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Tanya Jawab</p>
      <h2 class="section__title">Yang Sering <span class="grad-text">Ditanyakan</span></h2>
    </header>

    <div class="faq" data-reveal>
      <?php foreach (cfg('faq', []) as $i => $f): ?>
        <details class="faq__item" <?= $i === 0 ? 'open' : '' ?>>
          <summary><span class="faq__qmark">0<?= $i + 1 ?></span><?= e($f['q']) ?><span class="faq__chevron" aria-hidden="true"></span></summary>
          <div class="faq__a"><p><?= e($f['a']) ?></p></div>
        </details>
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
      <p class="section__lead">Ceritakan rencana usaha dan lokasi Anda — kami petakan jalur perizinannya, tanpa biaya awal.</p>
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
            <?php if (wa_link()): ?>
              <a class="btn btn--ghost btn--sm" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
            <?php endif; ?>
            <?php if ($email = cfg('contact.email')): ?>
              <a class="btn btn--ghost btn--sm" href="mailto:<?= e($email) ?>">Email Kami</a>
            <?php endif; ?>
            <a class="btn btn--ghost btn--sm" href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode((string) cfg('contact.maps_query', '')) ?>" target="_blank" rel="noopener">Lihat Peta ↗</a>
          </div>

          <p class="contact__note">Layanan lingkup nasional · Kunjungan lokasi dapat dijadwalkan.</p>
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
          <span>Layanan yang Dibutuhkan <b>*</b></span>
          <select name="layanan" required>
            <option value="" disabled selected>Pilih layanan…</option>
            <?php foreach (cfg('services', []) as $s): ?>
              <option value="<?= e($s['title']) ?>"><?= e($s['title']) ?></option>
            <?php endforeach; ?>
            <option value="Belum Yakin / Perlu Diskusi">Belum Yakin / Perlu Diskusi</option>
          </select>
        </label>

        <label class="field">
          <span>Ceritakan Proyek / Lokasi Anda <b>*</b></span>
          <textarea name="pesan" required maxlength="2000" rows="5" placeholder="Contoh: Saya akan membangun gudang di Cimahi, lahan seluas 2.000 m², status HGB…"></textarea>
        </label>

        <button class="btn btn--gold btn--block" type="submit" id="submitBtn">
          Kirim Permintaan Konsultasi <span aria-hidden="true">→</span>
        </button>
        <p class="contact__privacy">Data Anda digunakan hanya untuk keperluan konsultasi dan tidak dibagikan ke pihak lain.</p>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
