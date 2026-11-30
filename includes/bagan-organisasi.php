<?php
/**
 * Bagan Struktur Organisasi — selaras ISO 9001:2015.
 * v3.0.5: dipakai bersama oleh /tim/ (pages/tim.page.php) dan beranda (index.php).
 * Data divisi inline; fungsi asset() & service_icon() dari includes/functions.php.
 */
?>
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
            <img class="org__ava" src="<?= e(asset('assets/img/tim/nani.jpg')) ?>" alt="Foto Mrs. Nani Yuningsih" width="48" height="48" loading="lazy" onerror="this.remove()">
            <span class="org__role">Komisaris</span>
            <span class="org__name">Mrs. Nani Yuningsih</span>
            <span class="org__tag">Pengawasan strategis &amp; tata kelola</span>
          </div>
        </div>
        <div class="org__cell org__cell--root">
          <div class="org__node org__node--root">
            <img class="org__ava org__ava--lg" src="<?= e(asset('assets/img/tim/na.jpg')) ?>" alt="Foto Ms. Na Hari Andazani" width="58" height="58" loading="lazy" onerror="this.remove()">
            <span class="org__role">Direktur Utama</span>
            <span class="org__name">Ms. Na Hari Andazani</span>
            <span class="org__tag">Pimpinan puncak — Pasal 5.1 Kepemimpinan</span>
          </div>
        </div>
        <div class="org__cell org__cell--side">
          <div class="org__node org__node--side">
            <img class="org__ava" src="<?= e(asset('assets/img/tim/gugun.jpg')) ?>" alt="Foto Gugun Gunara" width="48" height="48" loading="lazy" onerror="this.remove()">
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
            <img class="org__ava" src="<?= e(asset('assets/img/tim/ramayandi.jpg')) ?>" alt="Foto Mr. Ramayandi" width="48" height="48" loading="lazy" onerror="this.remove()">
            <span class="org__role">Manager Operasional</span>
            <span class="org__name">Mr. Ramayandi</span>
            <span class="org__tag">Pasal 5.3 — Tanggung jawab &amp; kewenangan</span>
          </div>
        </div>
        <div class="org__cell org__cell--mgr">
          <div class="org__node">
            <img class="org__ava" src="<?= e(asset('assets/img/tim/yadi.jpg')) ?>" alt="Foto Mr. Yadi Edi Sunandar" width="48" height="48" loading="lazy" onerror="this.remove()">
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
