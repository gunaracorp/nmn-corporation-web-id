<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Unduh dokumen portal klien (Langkah 32, v2.4 admin).
 * GET ?f=<id> → auth (klien: milik sendiri; admin: &admin=1, dokumen klien mana pun)
 * → stream dari storage/klien/. storage/ diblokir .htaccess — ini satu-satunya pintu.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';
require __DIR__ . '/includes/admin-functions.php';

admin_session_start();
portal_security_headers();

$fileId = clean_text($_GET['f'] ?? '', 40);
$dok = null;

if (admin_auth() && ($_GET['admin'] ?? '') === '1') {
    // Admin: cari di seluruh klien
    if ($fileId !== '') {
        foreach (array_keys(portal_accounts()) as $u) {
            $berkas = portal_berkas_load((string) $u);
            foreach ($berkas['dokumen'] as $d) {
                if (($d['id'] ?? '') === $fileId) {
                    $path = portal_dir((string) $u) . '/dokumen/' . basename((string) ($d['file'] ?? ''));
                    if (is_file($path)) {
                        $dok = ['path' => $path, 'meta' => $d];
                    }
                    break 2;
                }
            }
        }
    }
} else {
    $klien = portal_require_auth();
    $user  = (string) $klien['user'];
    $dok = $fileId !== '' ? portal_dokumen_path($user, $fileId) : null;
}

if ($dok === null) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Dokumen tidak ditemukan atau bukan milik akun Anda.');
}

$path  = (string) $dok['path'];
$asli  = (string) ($dok['meta']['nama_asli'] ?? basename($path));
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime  = (string) $finfo->file($path);

header('Content-Type: ' . ($mime !== '' ? $mime : 'application/octet-stream'));
header('Content-Disposition: attachment; filename="' . str_replace('"', '', $asli) . '"');
header('Content-Length: ' . (string) filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
exit;
