<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Portal Klien: Login (Fase D / Langkah 28)
 * POST → autentikasi (accounts.json, password_hash) → sesi → dashboard.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';
require __DIR__ . '/includes/admin-functions.php';

portal_session_start();
portal_security_headers();

// Sudah login? langsung dashboard
if (portal_auth() !== null) {
    header('Location: portal-dashboard.php');
    exit;
}

// Logout (POST + CSRF — tidak bisa dipicu lintas situs)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['aksi'] ?? '') === 'logout') {
    if (csrf_check($_POST['csrf'] ?? null)) {
        session_destroy();
    }
    header('Location: portal.php');
    exit;
}

$err = '';
$lanjut = clean_text($_GET['lanjut'] ?? 'portal-dashboard.php', 60);
if (!str_starts_with($lanjut, 'portal-dashboard.php')) {
    $lanjut = 'portal-dashboard.php';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['aksi'] ?? '') === 'login') {
    if (!csrf_check($_POST['csrf'] ?? null) || !empty($_POST['website'])) {
        $err = 'Sesi tidak valid. Coba lagi.';
    } else {
        $user = strtolower(clean_text($_POST['username'] ?? '', 24));
        $pass = (string) ($_POST['password'] ?? '');
        $accounts = portal_accounts();
        $akun = $accounts[$user] ?? null;
        if (!preg_match('/^[a-z0-9_-]{2,24}$/', $user)) {
            $err = 'Username atau password salah.';
            portal_login_fail($user, $_SERVER['REMOTE_ADDR'] ?? '');
        } elseif (portal_login_block($user, $_SERVER['REMOTE_ADDR'] ?? '')) {
            $err = 'Terlalu banyak percobaan. Tunggu beberapa menit, lalu coba lagi.';
        } elseif ($akun === null || !password_verify($pass, (string) ($akun['hash'] ?? ''))) {
            $err = 'Username atau password salah.';
            portal_login_fail($user, $_SERVER['REMOTE_ADDR'] ?? '');
        } else {
            session_regenerate_id(true);
            $_SESSION['portal_user'] = $user;
            portal_login_reset($user, $_SERVER['REMOTE_ADDR'] ?? '');
            header('Location: ' . $lanjut);
            exit;
        }
    }
}

$baseUrl   = '';
$pageTitle = 'Portal Klien — Login | PT. Naharani Mandala Niaga';
$pageDesc  = 'Portal klien PT. Naharani Mandala Niaga: pantau status permintaan, unduh penawaran, dan kirim dokumen PO/surat jalan langsung ke tim kami.';
$jsonLd    = [];
require __DIR__ . '/includes/header.php';

$crumbs    = [['label' => 'Beranda', 'href' => 'index.php']];
$heroTitle = 'Portal <span class="grad-text">Klien</span>';
$heroLead  = 'Satu pintu untuk memantau semua permintaan Anda: status berkas real-time, dokumen PO &amp; surat jalan, dan riwayat serah terima — tanpa perlu bertanya lewat chat.';
require __DIR__ . '/includes/page-hero.php';
?>
<section class="section section--tight">
  <div class="container">
    <div class="portal-box" data-reveal>
      <span class="card__glow" aria-hidden="true"></span>
      <h2 class="card__title">Masuk ke Portal</h2>
      <p class="card__desc">Gunakan akun yang diberikan tim NMN saat onboarding. Belum punya akun? Hubungi Direktur Utama via WhatsApp — akun dibuat maksimal 1×24 jam kerja.</p>

      <?php if ($err !== ''): ?>
        <p class="form-status form-status--gagal" role="alert"><?= e($err) ?></p>
      <?php endif; ?>

      <form method="post" action="portal.php" class="portal-form" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="aksi" value="login">

        <label class="portal-form__label" for="puser">Username</label>
        <input id="puser" type="text" name="username" required maxlength="24" autocomplete="username" placeholder="mis. ptcontohjaya">

        <label class="portal-form__label" for="ppass">Password</label>
        <input id="ppass" type="password" name="password" required maxlength="100" autocomplete="current-password" placeholder="••••••••••">

        <button class="btn btn--gold portal-form__submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
      </form>

      <ul class="card__points portal-box__help">
        <li>Setiap dokumen Anda tersimpan di folder privat — hanya bisa diakses setelah login.</li>
        <li>Lupa password? WhatsApp <strong>0838 4900 0708</strong>, kami reset maksimal 1×24 jam kerja.</li>
      </ul>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
