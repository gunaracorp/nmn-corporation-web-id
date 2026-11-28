<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Portal Klien: Dashboard (Fase D / Langkah 29-32)
 * Status permintaan (timeline) + upload dokumen + daftar dokumen milik klien.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';
require __DIR__ . '/includes/admin-functions.php';

portal_security_headers();

$klien = portal_require_auth();
$user  = (string) $klien['user'];
$berkas = portal_berkas_load($user);

$statusList    = portal_status_list();
$kategoriList  = portal_kategori_list();

$st = (string) ($_GET['st'] ?? '');
$stMsg = match ($st) {
    'upload-ok'   => ['sukses', 'Dokumen berhasil dikirim. Tim NMN akan memeriksa dan mengonfirmasi lewat WhatsApp/email.'],
    'dok-hapus-ok' => ['sukses', 'Dokumen berhasil dihapus dari portal.'],
    'upload-gagal' => ['gagal', 'Upload ditolak: ' . clean_text($_GET['alasan'] ?? 'periksa kembali file Anda', 160)],
    'csrf'        => ['gagal', 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'],
    default       => null,
};

// Statistik ringkas
$aktif    = count(array_filter($berkas['permintaan'], fn ($p) => ($p['status'] ?? '') !== 'selesai'));
$selesai  = count($berkas['permintaan']) - $aktif;

function portal_h_size(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . ' MB';
    }
    return max(1, (int) ceil($bytes / 1024)) . ' KB';
}

$baseUrl   = '';
$pageTitle = 'Dashboard Klien — ' . ($klien['perusahaan'] ?? $klien['nama']) . ' | NMN Corporation';
$pageDesc  = 'Dashboard portal klien PT. Naharani Mandala Niaga.';
$jsonLd    = [];
require __DIR__ . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php'], ['label' => 'Portal Klien', 'href' => 'portal.php']];
$heroTitle = 'Dashboard <span class="grad-text">' . e($klien['perusahaan'] ?? $klien['nama']) . '</span>';
$heroLead  = 'Semua permintaan dan dokumen Anda dalam satu halaman — status berkas selalu jadi acuan kapan pun tim NMN atau tim internal Anda memeriksa progres.';
require __DIR__ . '/includes/page-hero.php';
?>
<section class="section section--tight">
  <div class="container">

    <div class="portal-top">
      <p class="portal-top__hello">Halo, <strong><?= e($klien['nama'] ?? $user) ?></strong> — akun <code><?= e($user) ?></code></p>
      <form method="post" action="portal.php" class="portal-top__out">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="aksi" value="logout">
        <button class="btn btn--ghost btn--sm" type="submit">Keluar <span aria-hidden="true">↩</span></button>
      </form>
    </div>

    <?php if ($stMsg !== null): ?>
      <p class="form-status form-status--<?= e($stMsg[0]) ?>" role="status"><?= e($stMsg[1]) ?></p>
    <?php endif; ?>

    <div class="portal-stats">
      <div class="portal-stat"><strong><?= count($berkas['permintaan']) ?></strong><span>Total permintaan</span></div>
      <div class="portal-stat"><strong><?= $aktif ?></strong><span>Sedang berjalan</span></div>
      <div class="portal-stat"><strong><?= $selesai ?></strong><span>Selesai</span></div>
      <div class="portal-stat"><strong><?= count($berkas['dokumen']) ?></strong><span>Dokumen tersimpan</span></div>
    </div>

    <!-- ── Daftar permintaan + timeline status ── -->
    <header class="section__head" style="margin-top: clamp(40px, 6vw, 64px);" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Status Berkas</p>
      <h2 class="section__title">Perjalanan Setiap <span class="grad-text">Permintaan</span></h2>
    </header>

    <?php if ($berkas['permintaan'] === []): ?>
      <div class="card portal-empty" data-reveal>
        <h3 class="card__title">Belum ada permintaan tercatat</h3>
        <p class="card__desc">Mulai dari form kontak di beranda — begitu quotation Anda dibuat, permintaan muncul di sini lengkap dengan status dan dokumennya.</p>
        <a class="btn btn--gold" href="index.php#kontak">Buat Permintaan Pertama <span aria-hidden="true">→</span></a>
      </div>
    <?php else: ?>
      <div class="portal-reqs">
        <?php foreach ($berkas['permintaan'] as $i => $p):
            $idxNow  = portal_status_index((string) ($p['status'] ?? 'permintaan'));
            $pesanNm = trim((string) ($p['pesan'] ?? ''));
        ?>
        <article class="card portal-req" data-reveal style="--d: <?= $i * 70 ?>ms">
          <div class="card__glow" aria-hidden="true"></div>
          <div class="portal-req__head">
            <span class="badge badge--gold"><?= e($p['id'] ?? '') ?></span>
            <time><?= e(tgl_id((string) ($p['tanggal'] ?? ''))) ?></time>
          </div>
          <h3 class="card__title"><?= e($p['judul'] ?? 'Permintaan') ?></h3>
          <p class="card__desc"><?= e($p['deskripsi'] ?? '') ?></p>

          <ol class="tl" aria-label="Status permintaan: <?= e($statusList[$p['status'] ?? 'permintaan'] ?? '-') ?>">
            <?php foreach ($statusList as $key => $label): $idx = portal_status_index((string) $key); ?>
              <li class="tl__step<?= $idx < $idxNow ? ' is-done' : ($idx === $idxNow ? ' is-now' : '') ?>">
                <span class="tl__dot" aria-hidden="true"></span><span class="tl__label"><?= e($label) ?></span>
              </li>
            <?php endforeach; ?>
          </ol>

          <?php if ($pesanNm !== ''): ?>
            <p class="portal-req__pesan"><strong>Pesan dari tim NMN:</strong> <?= e($pesanNm) ?></p>
          <?php endif; ?>
        </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- ── Upload dokumen ── -->
    <header class="section__head" style="margin-top: clamp(40px, 6vw, 64px);" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Kirim Dokumen</p>
      <h2 class="section__title">Upload <span class="grad-text">PO &amp; Dokumen</span></h2>
      <p class="section__lead">PDF, gambar, Word/Excel, atau ZIP — maksimal 10 MB per file. Dokumen masuk ke folder privat Anda dan langsung terlihat oleh tim NMN.</p>
    </header>

    <form class="card portal-upload" method="post" action="proses-portal-upload.php" enctype="multipart/form-data" data-reveal>
      <div class="card__glow" aria-hidden="true"></div>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="portal-upload__grid">
        <label class="portal-form__label" for="upreq">Permintaan terkait</label>
        <select id="upreq" name="permintaan" required>
          <?php foreach ($berkas['permintaan'] as $p): ?>
            <option value="<?= e((string) ($p['id'] ?? '')) ?>"><?= e(($p['id'] ?? '') . ' — ' . ($p['judul'] ?? '')) ?></option>
          <?php endforeach; ?>
        </select>

        <label class="portal-form__label" for="upkat">Kategori dokumen</label>
        <select id="upkat" name="kategori" required>
          <?php foreach ($kategoriList as $key => $label): ?>
            <option value="<?= e($key) ?>"><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>

        <label class="portal-form__label" for="upfile">Pilih file</label>
        <input id="upfile" type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx,.zip">

        <label class="portal-form__label" for="upcat">Catatan singkat (opsional)</label>
        <input id="upcat" type="text" name="catatan" maxlength="160" placeholder="mis. PO untuk batch 2, tanda tangan sudah lengkap">
      </div>
      <button class="btn btn--gold portal-form__submit" type="submit">Kirim Dokumen <span aria-hidden="true">↥</span></button>
    </form>

    <!-- ── Daftar dokumen ── -->
    <header class="section__head" style="margin-top: clamp(40px, 6vw, 64px);" data-reveal>
      <p class="eyebrow"><span class="eyebrow__dot"></span>Arsip Privat</p>
      <h2 class="section__title">Dokumen <span class="grad-text">Anda</span></h2>
    </header>

    <?php if ($berkas['dokumen'] === []): ?>
      <p class="card__desc portal-empty__text">Belum ada dokumen terunggah. Semua file yang Anda kirim di atas akan muncul di sini.</p>
    <?php else: ?>
      <div class="card portal-docs" data-reveal>
        <?php foreach ($berkas['dokumen'] as $d): ?>
          <div class="doc-row">
            <div class="doc-row__info">
              <strong><?= e((string) ($d['nama_asli'] ?? 'dokumen')) ?></strong>
              <span><?= e($kategoriList[$d['kategori'] ?? 'lain'] ?? 'Dokumen') ?> · <?= e((string) ($d['permintaan'] ?? '')) ?> · <?= e(portal_h_size((int) ($d['size'] ?? 0))) ?> · <?= e(tgl_id(substr((string) ($d['waktu'] ?? ''), 0, 10))) ?></span>
              <?php if (!empty($d['catatan'])): ?><em><?= e((string) $d['catatan']) ?></em><?php endif; ?>
            </div>
            <div class="doc-row__aksi">
              <a class="btn btn--ghost btn--sm" href="portal-dokumen.php?f=<?= e((string) ($d['id'] ?? '')) ?>">Unduh <span aria-hidden="true">↧</span></a>
              <form method="post" action="proses-portal-hapus.php" onsubmit="return confirm('Hapus dokumen ini dari portal?')">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="f" value="<?= e((string) ($d['id'] ?? '')) ?>">
                <button class="btn btn--ghost btn--sm doc-row__hapus" type="submit">Hapus</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
