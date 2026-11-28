<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Fungsi Portal Klien (v1, Fase D / Langkah 28-36)
 *
 * Autentikasi klien + penyimpanan berkas flat-file di storage/klien/.
 *storage/klien/ dilindungi storage/.htaccess (Require all denied) — dokumen klien
 * hanya bisa diunduh lewat portal-dokumen.php setelah login.
 *
 * Struktur data:
 *   storage/klien/accounts.json            → { user: {nama, perusahaan, hash, dibuat} }
 *   storage/klien/login-fail.json          → bucket rate-limit percobaan login gagal
 *   storage/klien/<user>/berkas.json       → { permintaan: [...], dokumen: [...] }
 *   storage/klien/<user>/dokumen/<hash>.<ext> → file upload klien
 *
 * Status permintaan (alur NMN, urut): permintaan → penawaran → po → eksekusi
 * → qc → distribusi → selesai.
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

define('PORTAL_DIR', __DIR__ . '/../storage/klien');
define('PORTAL_MAX_UPLOAD', 10 * 1024 * 1024); // 10 MB

// ── Status permintaan ────────────────────────────────────────────────────
function portal_status_list(): array
{
    return [
        'permintaan' => 'Permintaan Diterima',
        'penawaran'  => 'Penawaran Dikirim',
        'po'         => 'PO / Persetujuan',
        'eksekusi'   => 'Produksi / Pengadaan',
        'qc'         => 'QC & Serah Terima',
        'distribusi' => 'Distribusi',
        'selesai'    => 'Selesai',
    ];
}

function portal_status_index(string $status): int
{
    $list = array_keys(portal_status_list());
    return (int) array_search($status, $list, true);
}

// ── Kategori dokumen upload klien ────────────────────────────────────────
function portal_kategori_list(): array
{
    return [
        'po'          => 'Purchase Order / Kontrak',
        'surat-jalan' => 'Surat Jalan / DO',
        'bukti-bayar' => 'Bukti Pembayaran',
        'lain'        => 'Dokumen Lain',
    ];
}

// ── Sesi ─────────────────────────────────────────────────────────────────
function portal_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = (($_SERVER['HTTPS'] ?? '') === 'on')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('NMNPORTAL');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function portal_accounts(): array
{
    $file = PORTAL_DIR . '/accounts.json';
    if (!is_file($file)) {
        return [];
    }
    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function portal_auth(): ?array
{
    portal_session_start();
    if (empty($_SESSION['portal_user'])) {
        return null;
    }
    $accounts = portal_accounts();
    $user = (string) $_SESSION['portal_user'];
    if (!isset($accounts[$user])) {
        unset($_SESSION['portal_user']);
        return null;
    }
    return ['user' => $user] + $accounts[$user];
}

function portal_require_auth(): array
{
    $klien = portal_auth();
    if ($klien === null) {
        header('Location: portal.php?lanjut=' . urlencode($_SERVER['REQUEST_URI'] ?? 'portal-dashboard.php'));
        exit;
    }
    return $klien;
}

// ── Rate limit login gagal (per user+IP, 5 percobaan / 15 menit) ─────────
function portal_login_block(string $user, string $ip): bool
{
    $file = PORTAL_DIR . '/login-fail.json';
    $now  = time();
    $key  = sha1($user . '|' . $ip);
    $data = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    $bucket = $data[$key] ?? null;
    if (is_array($bucket) && $bucket['reset'] > $now && $bucket['count'] >= 5) {
        return true; // masih diblokir
    }
    return false;
}

function portal_login_fail(string $user, string $ip): void
{
    $file = PORTAL_DIR . '/login-fail.json';
    $now  = time();
    $key  = sha1($user . '|' . $ip);
    $data = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    $bucket = $data[$key] ?? ['count' => 0, 'reset' => $now + 15 * 60];
    if ($bucket['reset'] <= $now) {
        $bucket = ['count' => 0, 'reset' => $now + 15 * 60];
    }
    $bucket['count']++;
    $data[$key] = $bucket;
    // buang bucket kadaluarsa
    foreach ($data as $k => $b) {
        if (($b['reset'] ?? 0) <= $now) {
            unset($data[$k]);
        }
    }
    @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
}

function portal_login_reset(string $user, string $ip): void
{
    $file = PORTAL_DIR . '/login-fail.json';
    $key  = sha1($user . '|' . $ip);
    $data = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    unset($data[$key]);
    @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
}

// ── Berkas klien (permintaan + dokumen) ──────────────────────────────────
function portal_dir(string $user): string
{
    // user hanya [a-z0-9_-] — cegah traversal
    if (!preg_match('/^[a-z0-9_-]{2,24}$/', $user)) {
        throw new RuntimeException('User tidak valid');
    }
    return PORTAL_DIR . '/' . $user;
}

function portal_berkas_load(string $user): array
{
    $file = portal_dir($user) . '/berkas.json';
    $data = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
    if (!is_array($data)) {
        return ['permintaan' => [], 'dokumen' => []];
    }
    $data += ['permintaan' => [], 'dokumen' => []];
    return $data;
}

function portal_berkas_save(string $user, array $data): bool
{
    $dir  = portal_dir($user);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    return @file_put_contents($dir . '/berkas.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) !== false;
}

// ── Upload dokumen klien ─────────────────────────────────────────────────
function portal_upload_whitelist(): array
{
    // ekstensi => daftar MIME yang diperbolehkan (cek dengan finfo)
    return [
        'pdf'  => ['application/pdf'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'webp' => ['image/webp'],
        'doc'  => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'xls'  => ['application/vnd.ms-excel'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'zip'  => ['application/zip', 'application/x-zip-compressed'],
    ];
}

/**
 * Validasi + pindahkan file upload ke storage/klien/<user>/dokumen/.
 * Kembalikan [nama_file_random, nama_asli, size] atau throw RuntimeException.
 */
function portal_upload_simpan(string $user, array $fileInfo, string $kategori): array
{
    if (($fileInfo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal atau tidak ada file dipilih.');
    }
    $size = (int) ($fileInfo['size'] ?? 0);
    if ($size < 1 || $size > PORTAL_MAX_UPLOAD) {
        throw new RuntimeException('Ukuran file melebihi batas 10 MB.');
    }
    $tmp    = (string) $fileInfo['tmp_name'];
    $asli   = clean_text((string) ($fileInfo['name'] ?? ''), 120);
    $ext    = strtolower(pathinfo($asli, PATHINFO_EXTENSION));
    $mimeOk = portal_upload_whitelist();
    if ($asli === '' || !isset($mimeOk[$ext])) {
        throw new RuntimeException('Format tidak didukung. Gunakan: ' . implode(', ', array_keys($mimeOk)) . '.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = (string) $finfo->file($tmp);
    if (!in_array($mime, $mimeOk[$ext], true)) {
        throw new RuntimeException('Isi file tidak cocok dengan formatnya.');
    }
    if ($kategori === 'bukti-bayar' && !str_starts_with($mime, 'image/') && $mime !== 'application/pdf') {
        throw new RuntimeException('Bukti pembayaran hanya boleh gambar atau PDF.');
    }

    $dir = portal_dir($user) . '/dokumen';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $baru = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!@move_uploaded_file($tmp, $dir . '/' . $baru)) {
        throw new RuntimeException('Gagal menyimpan file.');
    }
    @chmod($dir . '/' . $baru, 0644);
    return [$baru, $asli, $size];
}

// ── Unduh dokumen (hanya milik klien yang login) ─────────────────────────
function portal_dokumen_path(string $user, string $fileId): ?array
{
    $berkas = portal_berkas_load($user);
    foreach ($berkas['dokumen'] as $d) {
        if (($d['id'] ?? '') === $fileId) {
            $path = portal_dir($user) . '/dokumen/' . basename((string) ($d['file'] ?? ''));
            if (is_file($path)) {
                return ['path' => $path, 'meta' => $d];
            }
            return null;
        }
    }
    return null;
}
