<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Handler aksi portal admin (Langkah 33+34).
 * POST only + CSRF. Aksi: simpan-status (→ email klien), permintaan-baru,
 * hapus-permintaan, set-email.
 */

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/portal-functions.php';
require __DIR__ . '/includes/admin-functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: admin-dashboard.php');
    exit;
}

admin_require_auth();
portal_security_headers();

if (!csrf_check($_POST['csrf'] ?? null)) {
    header('Location: admin-dashboard.php?st=csrf');
    exit;
}

$gagal = function (string $alasan): never {
    header('Location: admin-dashboard.php?st=gagal&alasan=' . urlencode($alasan));
    exit;
};

$aksi = (string) ($_POST['aksi'] ?? '');
$user = clean_text($_POST['user'] ?? '', 24);
$accounts = portal_accounts();

// user harus akun yang benar-benar ada
if (!array_key_exists($user, $accounts)) {
    $gagal('akun klien tidak ditemukan.');
}

$berkas   = portal_berkas_load($user);
$statusList = portal_status_list();

// ── simpan-status: perbarui tahap + catatan → riwayat → email klien ─────
if ($aksi === 'simpan-status') {
    $reqId = clean_text($_POST['id'] ?? '', 32);
    $status = (string) ($_POST['status'] ?? '');
    $pesan = clean_text($_POST['pesan'] ?? '', 300);
    $idx = null;
    foreach ($berkas['permintaan'] as $i => $p) {
        if (($p['id'] ?? '') === $reqId) {
            $idx = $i;
            break;
        }
    }
    if ($idx === null) {
        $gagal('permintaan tidak ditemukan.');
    }
    if (!isset($statusList[$status])) {
        $gagal('status tidak dikenal.');
    }
    $req = &$berkas['permintaan'][$idx];
    $statusLama = (string) ($req['status'] ?? 'permintaan');
    $pesanLama  = (string) ($req['pesan'] ?? '');
    $statusBerubah = $status !== $statusLama;
    $pesanBerubah  = $pesan !== $pesanLama;

    if ($statusBerubah || $pesanBerubah) {
        if ($statusBerubah) {
            nmn_riwayat_tambah($req, $statusLama, $status, $pesan);
            $req['status'] = $status;
        } else {
            $req['pesan'] = $pesan;
        }
        $req['update'] = date('Y-m-d');
        portal_berkas_save($user, $berkas);

        // Langkah 33: email otomatis ke klien bila email tercatat
        $emailKlien = (string) ($accounts[$user]['email'] ?? '');
        $hasil = nmn_email_status_klien(
            $emailKlien,
            (string) ($accounts[$user]['nama'] ?? $user),
            (string) ($accounts[$user]['perusahaan'] ?? $user),
            $req,
            $statusList[$status],
            $pesanBerubah
        );
        $emailTxt = $statusBerubah ? ('Notifikasi email: ' . match ($hasil) {
            'terkirim'       => 'terkirim ✓',
            'gagal'          => 'GAGAL (cek notify-log)',
            'tanpa-tujuan'   => 'tidak terkirim — email klien belum diisi',
            'mail-tidak-ada' => 'diabaikan (mail() tidak tersedia di lingkungan ini)',
            default          => $hasil,
        }) : 'Catatan diperbarui (status tidak berubah).';
        header('Location: admin-dashboard.php?st=status-ok&email=' . urlencode($emailTxt));
        exit;
    }
    header('Location: admin-dashboard.php?st=status-ok&email=' . urlencode('Tidak ada perubahan.'));
    exit;
}

// ── permintaan-baru: id otomatis PM-<tahun>-NNN ──────────────────────────
if ($aksi === 'permintaan-baru') {
    $judul = clean_text($_POST['judul'] ?? '', 120);
    $deskripsi = clean_text($_POST['deskripsi'] ?? '', 400);
    if ($judul === '' || $deskripsi === '') {
        $gagal('judul dan deskripsi wajib diisi.');
    }
    $nomor = count($berkas['permintaan']) + 1;
    $ids = array_column($berkas['permintaan'], 'id');
    do {
        $idBaru = 'PM-' . date('Y') . '-' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
        $nomor++;
    } while (in_array($idBaru, $ids, true));
    $berkas['permintaan'][] = [
        'id'        => $idBaru,
        'judul'     => $judul,
        'deskripsi' => $deskripsi,
        'tanggal'   => date('Y-m-d'),
        'update'    => date('Y-m-d'),
        'status'    => 'permintaan',
        'pesan'     => '',
    ];
    portal_berkas_save($user, $berkas);
    header('Location: admin-dashboard.php?st=req-baru-ok');
    exit;
}

// ── hapus-permintaan: hanya bila tidak ada dokumen terkait ───────────────
if ($aksi === 'hapus-permintaan') {
    $reqId = clean_text($_POST['id'] ?? '', 32);
    $punyaDok = (bool) array_filter($berkas['dokumen'], fn ($d) => ($d['permintaan'] ?? '') === $reqId);
    if ($punyaDok) {
        $gagal('permintaan masih memiliki dokumen — pindahkan/hapus dokumen dulu.');
    }
    $berkas['permintaan'] = array_values(array_filter($berkas['permintaan'], fn ($p) => ($p['id'] ?? '') !== $reqId));
    portal_berkas_save($user, $berkas);
    header('Location: admin-dashboard.php?st=req-hapus-ok');
    exit;
}

// ── set-email: kelola email notifikasi klien ─────────────────────────────
if ($aksi === 'set-email') {
    $email = trim((string) ($_POST['email'] ?? ''));
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $gagal('format email tidak valid.');
    }
    $accountsFile = PORTAL_DIR . '/accounts.json';
    if ($email === '') {
        unset($accounts[$user]['email']);
    } else {
        $accounts[$user]['email'] = $email;
    }
    @file_put_contents($accountsFile, json_encode($accounts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    header('Location: admin-dashboard.php?st=email-ok');
    exit;
}

$gagal('aksi tidak dikenal.');
