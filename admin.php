<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Portal Admin Internal: Login (Langkah 34)
 * Akun tunggal tim NMN (storage/admin/admin.json). Sesi terpisah dari klien.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';
require __DIR__ . '/includes/admin-functions.php';

admin_session_start();
portal_security_headers();

// Logout admin (POST + CSRF — tidak bisa dipicu lintas situs)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['aksi'] ?? '') === 'logout') {
    if (csrf_check($_POST['csrf'] ?? null)) {
        unset($_SESSION['nmn_admin']);
        session_destroy();
    }
    header('Location: admin.php');
    exit;
}

if (admin_auth()) {
    header('Location: admin-dashboard.php');
    exit;
}

$err = '';
$lanjut = clean_text($_GET['lanjut'] ?? 'admin-dashboard.php', 60);
if (!str_starts_with($lanjut, 'admin-dashboard.php')) {
    $lanjut = 'admin-dashboard.php';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['aksi'] ?? '') === 'login') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!csrf_check($_POST['csrf'] ?? null) || !empty($_POST['website'])) {
        $err = 'Sesi tidak valid. Coba lagi.';
    } elseif (admin_login_block($ip)) {
        $err = 'Terlalu banyak percobaan. Tunggu beberapa menit, lalu coba lagi.';
    } elseif (!admin_verify((string) ($_POST['password'] ?? ''))) {
        $err = 'Password admin salah.';
        admin_login_fail($ip);
    } else {
        session_regenerate_id(true);
        $_SESSION['nmn_admin'] = 'aktif';
        admin_login_reset($ip);
        header('Location: ' . $lanjut);
        exit;
    }
}

$baseUrl   = '';
$pageTitle = 'Portal Admin — PT. Naharani Mandala Niaga';
$pageDesc  = 'Antarmuka internal tim NMN: kelola klien, perbarui status berkas, dan catat riwayat kerja.';
$jsonLd    = [];
require __DIR__ . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Portal <span class="grad-text">Admin Internal</span>';
$heroLead  = 'Kendali penuh portal klien: kelola akun, perbarui status berkas tahap demi tahap, tinggalkan catatan kerja — setiap perubahan otomatis mengirim email ke klien.';
require __DIR__ . '/includes/page-hero.php';
?>
<section class="section section--tight">
  <div class="container">
    <div class="portal-box" data-reveal>
      <span class="card__glow" aria-hidden="true"></span>
      <h2 class="card__title">Masuk Admin</h2>
      <p class="card__desc">Area internal tim NMN. Password admin dikelola lewat <code>scripts/buat-akun-admin.php</code> di terminal hosting.</p>

      <?php if ($err !== ''): ?>
        <p class="form-status form-status--gagal" role="alert"><?= e($err) ?></p>
      <?php endif; ?>

      <form method="post" action="admin.php" class="portal-form" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="aksi" value="login">

        <label class="portal-form__label" for="apass">Password Admin</label>
        <input id="apass" type="password" name="password" required maxlength="100" autocomplete="current-password" placeholder="••••••••••">

        <button class="btn btn--gold portal-form__submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
      </form>

      <ul class="card__points portal-box__help">
        <li>Perubahan status otomatis tercatat di riwayat dan dikirim ke email klien.</li>
        <li>Klien tetap tidak dapat mengakses area ini — sesi klien dan admin dipisah.</li>
      </ul>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
