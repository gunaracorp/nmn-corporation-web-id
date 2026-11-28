<?php
/**
 * Buat / reset password admin portal internal (Langkah 34) — CLI saja.
 *
 *   php scripts/buat-akun-admin.php            → password baru kuat (tampil sekali)
 *   php scripts/buat-akun-admin.php "pw-tersimpan" → set password tertentu
 *
 * Hash tersimpan di storage/admin/admin.json (bcrypt). Commit & push agar ikut deploy:
 *   git add -f storage/admin/admin.json && git commit -m "akun admin" && git push
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Hanya via CLI.');
}

$root = dirname(__DIR__);
require $root . '/includes/functions.php';
require $root . '/includes/portal-functions.php';
require $root . '/includes/admin-functions.php';

if (!is_dir(ADMIN_DIR)) {
    @mkdir(ADMIN_DIR, 0755, true);
}

$pass = (string) ($argv[1] ?? '');
if ($pass === '') {
    $pass = 'NMN-ADMIN-' . bin2hex(random_bytes(8));
    echo "Password admin dibuat otomatis:\n  password : {$pass}\n  (catat sekarang — tidak ditampilkan lagi)\n";
} else {
    if (strlen($pass) < 10) {
        exit("Password minimal 10 karakter.\n");
    }
    echo "Password admin diatur dari argumen.\n";
}

@file_put_contents(admin_hash_file(), json_encode([
    'hash'   => password_hash($pass, PASSWORD_DEFAULT),
    'dibuat' => date('Y-m-d H:i:s'),
], JSON_PRETTY_PRINT), LOCK_EX);
@chmod(admin_hash_file(), 0640);

echo "Selesai. Login admin: /admin.php\n";
