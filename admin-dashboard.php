<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Portal Admin Internal: Dashboard (Langkah 34)
 * Kelola klien: perbarui status berkas + catatan kerja (→ email otomatis, Langkah 33),
 * tambah/hapus permintaan, kelola email klien, pantau riwayat & log notifikasi.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';
require __DIR__ . '/includes/admin-functions.php';

admin_require_auth();
portal_security_headers();

$statusList   = portal_status_list();
$kategoriList = portal_kategori_list();
$accounts     = portal_accounts();

$st = (string) ($_GET['st'] ?? '');
$stMsg = match ($st) {
    'status-ok'    => ['sukses', 'Status permintaan diperbarui — riwayat dicatat. ' . clean_text($_GET['email'] ?? '', 80)],
    'req-baru-ok'  => ['sukses', 'Permintaan baru dibuat dan terlihat di dashboard klien.'],
    'req-hapus-ok' => ['sukses', 'Permintaan dihapus dari dashboard klien.'],
    'email-ok'     => ['sukses', 'Email klien tersimpan — notifikasi status akan dikirim ke sana.'],
    'csrf'         => ['gagal', 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'],
    'gagal'        => ['gagal', 'Aksi ditolak: ' . clean_text($_GET['alasan'] ?? 'periksa input', 160)],
    default        => null,
};

// Statistik ringkas
$jmlKlien = count($accounts);
$totalReq = 0; $totalDok = 0; $aktifReq = 0;
foreach ($accounts as $u => $akun) {
    $b = portal_berkas_load((string) $u);
    $totalReq += count($b['permintaan']);
    $totalDok += count($b['dokumen']);
    $aktifReq += count(array_filter($b['permintaan'], fn ($p) => ($p['status'] ?? '') !== 'selesai'));
}

// 5 notifikasi terakhir
$logNotif = [];
$logFile = PORTAL_DIR . '/notify-log.jsonl';
if (is_file($logFile)) {
    $baris = @file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach (array_slice(array_reverse($baris), 0, 5) as $b) {
        $d = json_decode($b, true);
        if (is_array($d)) {
            $logNotif[] = $d;
        }
    }
}

$baseUrl   = '';
$pageTitle = 'Portal Admin — Dashboard Internal | NMN Corporation';
$pageDesc  = 'Dashboard internal tim NMN.';
$jsonLd    = [];
require __DIR__ . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php'], ['label' => 'Portal Admin', 'href' => 'admin.php']];
$heroTitle = 'Dashboard <span class="grad-text">Admin</span>';
$heroLead  = 'Semua klien, permintaan, dan dokumen dalam satu panel — perbarui status di sini dan portal klien langsung mengikuti.';
require __DIR__ . '/includes/page-hero.php';
?>
<section class="section section--tight">
  <div class="container">

    <div class="portal-top">
      <p class="portal-top__hello">Masuk sebagai <strong>Tim NMN</strong> — sesi admin</p>
      <form method="post" action="admin.php" class="portal-top__out">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="aksi" value="logout">
        <button class="btn btn--ghost btn--sm" type="submit">Keluar <span aria-hidden="true">↩</span></button>
      </form>
    </div>

    <?php if ($stMsg !== null): ?>
      <p class="form-status form-status--<?= e($stMsg[0]) ?>" role="status"><?= e($stMsg[1]) ?></p>
    <?php endif; ?>

    <div class="portal-stats">
      <div class="portal-stat"><strong><?= $jmlKlien ?></strong><span>Akun klien</span></div>
      <div class="portal-stat"><strong><?= $aktifReq ?></strong><span>Permintaan berjalan</span></div>
      <div class="portal-stat"><strong><?= $totalReq ?></strong><span>Total permintaan</span></div>
      <div class="portal-stat"><strong><?= $totalDok ?></strong><span>Dokumen klien</span></div>
    </div>

    <?php if ($accounts === []): ?>
      <div class="card portal-empty" data-reveal style="margin-top: 40px;">
        <h3 class="card__title">Belum ada akun klien</h3>
        <p class="card__desc">Buat lewat terminal: <code>php scripts/buat-akun-klien.php &lt;username&gt; "Nama" "PT Perusahaan"</code></p>
      </div>
    <?php endif; ?>

    <?php foreach ($accounts as $user => $akun):
        $berkas = portal_berkas_load((string) $user);
        $emailKlien = (string) ($akun['email'] ?? '');
    ?>
    <article class="card admin-klien" data-reveal style="margin-top: clamp(28px, 4vw, 44px);">
      <div class="card__glow" aria-hidden="true"></div>
      <div class="admin-klien__head">
        <div>
          <h3 class="card__title" style="margin-bottom: 4px;"><?= e((string) ($akun['perusahaan'] ?? $user)) ?></h3>
          <p class="card__desc" style="margin: 0; font-size: 13.5px;">akun <code><?= e((string) $user) ?></code> · <?= e((string) ($akun['nama'] ?? '')) ?> · <?= $emailKlien !== '' ? 'email <code>' . e($emailKlien) . '</code>' : '<em>email belum diisi</em>' ?> · dibuat <?= e(tgl_id(substr((string) ($akun['dibuat'] ?? ''), 0, 10))) ?></p>
        </div>
        <form method="post" action="admin-aksi.php" class="admin-email">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="aksi" value="set-email">
          <input type="hidden" name="user" value="<?= e((string) $user) ?>">
          <input type="email" name="email" value="<?= e($emailKlien) ?>" placeholder="email@klien.id" maxlength="120">
          <button class="btn btn--ghost btn--sm" type="submit">Simpan Email</button>
        </form>
      </div>

      <?php foreach ($berkas['permintaan'] as $p):
          $statusNow = (string) ($p['status'] ?? 'permintaan');
      ?>
      <div class="admin-req">
        <div class="admin-req__info">
          <span class="badge badge--gold"><?= e((string) ($p['id'] ?? '')) ?></span>
          <strong><?= e((string) ($p['judul'] ?? '')) ?></strong>
          <span class="admin-req__meta">Sekarang: <em><?= e($statusList[$statusNow] ?? '-') ?></em><?= ($p['update'] ?? '') !== '' ? ' · update ' . e(tgl_id(substr((string) $p['update'], 0, 10))) : '' ?></span>
        </div>
        <form method="post" action="admin-aksi.php" class="admin-req__form">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="aksi" value="simpan-status">
          <input type="hidden" name="user" value="<?= e((string) $user) ?>">
          <input type="hidden" name="id" value="<?= e((string) ($p['id'] ?? '')) ?>">
          <select name="status" aria-label="Status baru">
            <?php foreach ($statusList as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $key === $statusNow ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <textarea name="pesan" rows="2" maxlength="300" placeholder="Catatan kerja untuk klien (opsional — ikut terkirim via email)"><?= e((string) ($p['pesan'] ?? '')) ?></textarea>
          <div class="admin-req__tombol">
            <button class="btn btn--gold btn--sm" type="submit">Simpan &amp; Kirim Email</button>
            <?php if (empty($p['riwayat']) && count(array_filter($berkas['dokumen'], fn ($d) => ($d['permintaan'] ?? '') === ($p['id'] ?? ''))) === 0): ?>
              <button class="btn btn--ghost btn--sm doc-row__hapus" type="submit" form="hapus-<?= e((string) ($p['id'] ?? '')) ?>" formaction="admin-aksi.php" name="aksi" value="hapus-permintaan" onclick="return confirm('Hapus permintaan <?= e((string) ($p['id'] ?? '')) ?>?')">Hapus</button>
            <?php endif; ?>
          </div>
        </form>
        <form id="hapus-<?= e((string) ($p['id'] ?? '')) ?>" method="post" action="admin-aksi.php">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="aksi" value="hapus-permintaan">
          <input type="hidden" name="user" value="<?= e((string) $user) ?>">
          <input type="hidden" name="id" value="<?= e((string) ($p['id'] ?? '')) ?>">
        </form>
        <?php if (!empty($p['riwayat'])): ?>
        <details class="admin-riwayat">
          <summary>Riwayat (<?= count($p['riwayat']) ?>)</summary>
          <?php foreach ($p['riwayat'] as $r): ?>
            <p><span><?= e(substr((string) ($r['waktu'] ?? ''), 0, 16)) ?></span> · <?= e(($statusList[$r['status_dari'] ?? ''] ?? '?')) ?> → <strong><?= e(($statusList[$r['status_ke'] ?? ''] ?? '?')) ?></strong><?= ($r['pesan'] ?? '') !== '' ? ' — ' . e((string) $r['pesan']) : '' ?></p>
          <?php endforeach; ?>
        </details>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>

      <?php if ($berkas['dokumen'] !== []): ?>
      <details class="admin-dokumen">
        <summary>Dokumen klien (<?= count($berkas['dokumen']) ?>)</summary>
        <?php foreach ($berkas['dokumen'] as $d): ?>
          <p><a href="portal-dokumen.php?f=<?= e((string) ($d['id'] ?? '')) ?>&admin=1"><?= e((string) ($d['nama_asli'] ?? '')) ?></a> · <?= e($kategoriList[$d['kategori'] ?? 'lain'] ?? 'Dokumen') ?> · <?= e((string) ($d['permintaan'] ?? '')) ?> · <?= e(tgl_id(substr((string) ($d['waktu'] ?? ''), 0, 10))) ?></p>
        <?php endforeach; ?>
      </details>
      <?php endif; ?>

      <form method="post" action="admin-aksi.php" class="admin-req-baru">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="aksi" value="permintaan-baru">
        <input type="hidden" name="user" value="<?= e((string) $user) ?>">
        <input type="text" name="judul" required maxlength="120" placeholder="Judul permintaan baru — mis. Pengadaan ATK Februari">
        <textarea name="deskripsi" rows="2" required maxlength="400" placeholder="Deskripsi singkat"></textarea>
        <button class="btn btn--ghost btn--sm" type="submit">+ Buat Permintaan</button>
      </form>
    </article>
    <?php endforeach; ?>

    <?php if ($logNotif !== []): ?>
    <details class="admin-log" data-reveal style="margin-top: clamp(28px, 4vw, 44px);">
      <summary>Log notifikasi email — 5 terakhir</summary>
      <?php foreach ($logNotif as $n): ?>
        <p><span><?= e(substr((string) ($n['waktu'] ?? ''), 0, 16)) ?></span> · <?= e((string) ($n['jenis'] ?? '')) ?> → <?= e((string) ($n['tujuan'] ?? '')) ?: '<em>tanpa tujuan</em>' ?> · <strong><?= e((string) ($n['status'] ?? '')) ?></strong> · <?= e((string) ($n['subjek'] ?? '')) ?></p>
      <?php endforeach; ?>
    </details>
    <?php endif; ?>

  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
