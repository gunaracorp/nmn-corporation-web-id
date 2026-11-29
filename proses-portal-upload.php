<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Handler upload dokumen portal klien (Langkah 30-31)
 * POST → auth → CSRF → validasi → simpan ke storage/klien/<user>/dokumen/ → meta.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';
require __DIR__ . '/includes/admin-functions.php';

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

$berkas  = portal_berkas_load($user);
$reqIds  = array_column($berkas['permintaan'], 'id');
$reqId   = clean_text($_POST['permintaan'] ?? '', 32);
$kategori = clean_text($_POST['kategori'] ?? '', 24);
$catatan = clean_text($_POST['catatan'] ?? '', 160);

$gagal = function (string $alasan): never {
    header('Location: portal-dashboard.php?st=upload-gagal&alasan=' . urlencode($alasan));
    exit;
};

// Permintaan & kategori harus ada di daftar milik klien (bukan nilai acak)
if ($reqId === '' || !in_array($reqId, $reqIds, true)) {
    $gagal('pilih permintaan yang valid.');
}
if (!array_key_exists($kategori, portal_kategori_list())) {
    $gagal('kategori dokumen tidak dikenal.');
}

try {
    [$baru, $asli, $size] = portal_upload_simpan($user, $_FILES['file'] ?? [], $kategori);
} catch (RuntimeException $e) {
    $gagal($e->getMessage());
}

$berkas['dokumen'][] = [
    'id'         => 'D-' . bin2hex(random_bytes(5)),
    'permintaan' => $reqId,
    'kategori'   => $kategori,
    'nama_asli'  => $asli,
    'file'       => $baru,
    'size'       => $size,
    'catatan'    => $catatan,
    'waktu'      => date('Y-m-d H:i:s'),
];
portal_berkas_save($user, $berkas);

// Langkah 33: notifikasi email ke tim NMN (best-effort, selalu tercatat di log)
nmn_email_upload_tim($user, (string) ($klien['perusahaan'] ?? $user), $berkas['dokumen'][array_key_last($berkas['dokumen'])]);

header('Location: portal-dashboard.php?st=upload-ok');
exit;
