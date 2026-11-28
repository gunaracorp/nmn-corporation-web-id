<?php
/**
 * Buat / reset akun klien portal (CLI — jalankan di terminal cPanel atau lokal).
 *
 * Buat akun baru:
 *   php scripts/buat-akun-klien.php <username> "Nama Kontak" "PT Perusahaan"
 * Reset password akun yang sudah ada:
 *   php scripts/buat-akun-klien.php <username> --reset
 *
 * Password kuat dibuat otomatis dan ditampilkan SEKALI — catat, lalu kirim ke klien
 * lewat WhatsApp/email (sarankan klien segera ganti via perintah --reset bersama kita).
 *
 * username: 2-24 karakter, huruf kecil/angka/-/_. Setelah selesai, commit accounts.json
 * (sudah di-include dari .gitignore) agar ikut ter-deploy.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Hanya via CLI.');
}

$root = dirname(__DIR__);
require $root . '/includes/functions.php';
require $root . '/includes/portal-functions.php';

$user = strtolower(trim((string) ($argv[1] ?? '')));
$reset = in_array('--reset', $argv, true);
$nama = (string) ($argv[2] ?? '');
$perusahaan = (string) ($argv[3] ?? '');
$email = trim((string) ($argv[4] ?? '')); // opsional — untuk notifikasi email status
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Email tidak valid: {$email}\n");
}

if ($reset && $user !== '') {
    $accountsFile = PORTAL_DIR . '/accounts.json';
    $accounts = is_file($accountsFile) ? (json_decode((string) file_get_contents($accountsFile), true) ?: []) : [];
    if (!isset($accounts[$user])) {
        exit("Akun '{$user}' tidak ditemukan.\n");
    }
    $pass = 'NMN-' . bin2hex(random_bytes(8));
    $accounts[$user]['hash'] = password_hash($pass, PASSWORD_DEFAULT);
    file_put_contents($accountsFile, json_encode($accounts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo "Password '{$user}' direset.\n  password baru : {$pass}\n";
    exit;
}

if (!preg_match('/^[a-z0-9_-]{2,24}$/', $user) || $nama === '' || $perusahaan === '') {
    exit("Pemakaian:\n  php scripts/buat-akun-klien.php <username> \"Nama Kontak\" \"PT Perusahaan\" [email@klien.id]\n  php scripts/buat-akun-klien.php <username> --reset\n");
}

$accountsFile = PORTAL_DIR . '/accounts.json';
$accounts = is_file($accountsFile) ? (json_decode((string) file_get_contents($accountsFile), true) ?: []) : [];
if (isset($accounts[$user])) {
    exit("Akun '{$user}' sudah ada. Untuk ganti password: php scripts/buat-akun-klien.php {$user} --reset\n");
}

$pass = 'NMN-' . bin2hex(random_bytes(8));
$accounts[$user] = [
    'nama'       => $nama,
    'perusahaan' => $perusahaan,
    'hash'       => password_hash($pass, PASSWORD_DEFAULT),
    'dibuat'     => date('Y-m-d H:i:s'),
];
if ($email !== '') {
    $accounts[$user]['email'] = $email;
}
file_put_contents($accountsFile, json_encode($accounts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

echo "Akun dibuat:\n  user        : {$user}\n  password    : {$pass}\n  klien       : {$nama} — {$perusahaan}\n" . ($email !== '' ? "  email       : {$email} (notif status aktif)\n" : "  email       : belum diisi — bisa diatur lewat dashboard admin\n");
echo "\nLanjutkan:\n  1. Catat password, kirim ke klien.\n  2. git add -f storage/klien/accounts.json && git commit && git push (agar ikut deploy).\n";
