<?php
/**
 * Seed portal klien (dijalankan sekali via CLI): akun demo + data contoh + 1 dokumen contoh.
 * Password ditampilkan SEKALI di terminal — catat, lalu bagikan ke pemilik akun demo.
 *
 * Pemakaian: php scripts/seed-portal-demo.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/includes/functions.php';
require $root . '/includes/portal-functions.php';

$dir = PORTAL_DIR;
if (!is_dir($dir . '/demo/dokumen')) {
    @mkdir($dir . '/demo/dokumen', 0755, true);
}

// ── Akun demo ────────────────────────────────────────────────────────────
$accountsFile = $dir . '/accounts.json';
$accounts = is_file($accountsFile) ? (json_decode((string) file_get_contents($accountsFile), true) ?: []) : [];
if (!isset($accounts['demo'])) {
    $pass = 'NMN-' . bin2hex(random_bytes(8)); // 20 karakter
    $accounts['demo'] = [
        'nama'        => 'Klien Demo',
        'perusahaan'  => 'PT Contoh Jaya',
        'hash'        => password_hash($pass, PASSWORD_DEFAULT),
        'dibuat'      => date('Y-m-d H:i:s'),
    ];
    file_put_contents($accountsFile, json_encode($accounts, JSON_PRETTY_PRINT), LOCK_EX);
    echo "AKUN DEMO\n  user     : demo\n  password : {$pass}\n  (catat sekarang — tidak ditampilkan lagi)\n\n";
} else {
    echo "Akun demo sudah ada — password tidak diubah.\n\n";
}

// ── Data permintaan contoh ───────────────────────────────────────────────
$berkasFile = $dir . '/demo/berkas.json';
if (!is_file($berkasFile)) {
    $berkas = [
        'permintaan' => [
            [
                'id'        => 'PM-2026-014',
                'judul'     => '250 pcs Seragam Kerja Bordir Logo',
                'deskripsi' => 'Konveksi seragam kerja katun drill bordir logo untuk tim lapangan, distribusi per unit ke 3 lokasi cabang.',
                'tanggal'   => date('Y-m-d', strtotime('-6 day')),
                'update'    => date('Y-m-d', strtotime('-1 day')),
                'status'    => 'eksekusi',
                'pesan'     => 'Sampel (mockup) sudah disetujui — produksi berjalan, target jadi 2 minggu.',
            ],
            [
                'id'        => 'PM-2026-015',
                'judul'     => 'Pengadaan ATK Bulanan Cabang Bandung',
                'deskripsi' => 'Restock ATK 12 item katalog untuk kantor pusat: kertas, tinta, perlengkapan meja, dan elektronik kantor kecil.',
                'tanggal'   => date('Y-m-d', strtotime('-2 day')),
                'update'    => date('Y-m-d', strtotime('-1 day')),
                'status'    => 'penawaran',
                'pesan'     => 'Quotation resmi sudah dikirim ke email Anda — silakan review, atau upload PO bila sudah disetujui.',
            ],
        ],
        'dokumen' => [],
    ];
    file_put_contents($berkasFile, json_encode($berkas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo "Berkas demo dibuat (2 permintaan contoh).\n";
} else {
    echo "Berkas demo sudah ada — dilewati.\n";
}

// ── 1 dokumen contoh (salinan checklist, jadi arsip bisa dilihat) ────────
$sumber = $root . '/assets/unduh/Checklist-Pengadaan-12-Poin-NMN.pdf';
$tujuan = $dir . '/demo/dokumen/Contoh-Dokumen-Portal.pdf';
if (is_file($sumber) && !is_file($tujuan)) {
    copy($sumber, $tujuan);
    $berkas = json_decode((string) file_get_contents($berkasFile), true) ?: [];
    $berkas['dokumen'][] = [
        'id'         => 'D-' . bin2hex(random_bytes(5)),
        'permintaan' => 'PM-2026-015',
        'kategori'   => 'lain',
        'nama_asli'  => 'Contoh-Dokumen-Portal.pdf',
        'file'       => 'Contoh-Dokumen-Portal.pdf',
        'size'       => filesize($tujuan),
        'catatan'    => 'Dokumen contoh untuk melihat fitur arsip & unduh.',
        'waktu'      => date('Y-m-d H:i:s'),
    ];
    file_put_contents($berkasFile, json_encode($berkas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo "Dokumen contoh ditambahkan ke arsip demo.\n";
}

echo "Selesai.\n";
