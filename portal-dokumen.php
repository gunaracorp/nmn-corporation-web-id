<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Unduh dokumen portal klien (Langkah 32).
 * GET ?f=<id> → auth → verifikasi dokumen milik klien → stream dari storage/klien/.
 * storage/ diblokir langsung oleh .htaccess — satu-satunya pintu keluar file.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';

$klien = portal_require_auth();
$user  = (string) $klien['user'];

$fileId = clean_text($_GET['f'] ?? '', 40);
$dok = $fileId !== '' ? portal_dokumen_path($user, $fileId) : null;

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
