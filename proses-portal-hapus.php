<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Hapus dokumen portal klien (hanya milik sendiri).
 * POST → auth → CSRF → cari meta → unlink file → simpan ulang meta.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: portal-dashboard.php');
    exit;
}

$klien = portal_require_auth();
$user  = (string) $klien['user'];

if (!csrf_check($_POST['csrf'] ?? null)) {
    header('Location: portal-dashboard.php?st=csrf');
    exit;
}

$fileId = clean_text($_POST['f'] ?? '', 40);
if ($fileId === '' || ($dok = portal_dokumen_path($user, $fileId)) === null) {
    header('Location: portal-dashboard.php?st=upload-gagal&alasan=' . urlencode('dokumen tidak ditemukan.'));
    exit;
}

@unlink((string) $dok['path']);

$berkas = portal_berkas_load($user);
$berkas['dokumen'] = array_values(array_filter(
    $berkas['dokumen'],
    fn ($d) => ($d['id'] ?? '') !== $fileId
));
portal_berkas_save($user, $berkas);

header('Location: portal-dashboard.php?st=dok-hapus-ok');
exit;
