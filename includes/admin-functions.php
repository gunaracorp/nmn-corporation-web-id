<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Fungsi Portal Admin Internal (Langkah 34) + Notifikasi
 * email otomatis (Langkah 33).
 *
 * Admin = tim NMN (satu akun, password bcrypt di storage/admin/admin.json, dibuat
 * via scripts/buat-akun-admin.php). Sesi terpisah dari sesi klien (key sesi berbeda).
 *
 * Notifikasi email (Langkah 33): setiap perubahan tahap permintaan oleh admin memicu
 * email berformat rapi ke email klien (bila tercatat) — via mail() hosting (best-effort).
 * Semua percobaan kirim dicatat di storage/notify-log.jsonl agar bisa diaudit meski
 * mail() tidak tersedia di lingkungan pengembangan.
 */

declare(strict_types=1);

require_once __DIR__ . '/portal-functions.php';

define('ADMIN_DIR', __DIR__ . '/../storage/admin');

// ── Sesi admin (terpisah dari sesi klien) ────────────────────────────────
function admin_session_start(): void
{
    portal_session_start(); // satu cookie NMNPORTAL; identitas dibedakan key $_SESSION
}

function admin_hash_file(): string
{
    return ADMIN_DIR . '/admin.json';
}

function admin_auth(): bool
{
    admin_session_start();
    return !empty($_SESSION['nmn_admin']) && $_SESSION['nmn_admin'] === 'aktif' && is_file(admin_hash_file());
}

function admin_require_auth(): void
{
    if (!admin_auth()) {
        header('Location: admin.php?lanjut=' . urlencode($_SERVER['REQUEST_URI'] ?? 'admin-dashboard.php'));
        exit;
    }
}

function admin_verify(string $password): bool
{
    $data = json_decode((string) file_get_contents(admin_hash_file()), true);
    return is_array($data) && isset($data['hash']) && password_verify($password, (string) $data['hash']);
}

// Rate limit admin: pakai bucket portal, key khusus
function admin_login_block(string $ip): bool
{
    return portal_login_block('__admin__', $ip);
}
function admin_login_fail(string $ip): void
{
    portal_login_fail('__admin__', $ip);
}
function admin_login_reset(string $ip): void
{
    portal_login_reset('__admin__', $ip);
}

// ── Header keamanan untuk semua halaman portal/admin (Langkah 35) ────────
function portal_security_headers(): void
{
    if (!headers_sent()) {
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('X-Content-Type-Options: nosniff');
    }
}

// ── Notifikasi email otomatis (Langkah 33) ───────────────────────────────
function nmn_email_from(): string
{
    return (string) cfg('contact.email', 'admin@nmncorporation.web.id');
}

function nmn_email_log(string $jenis, string $tujuan, string $subjek, string $status, array $meta = []): void
{
    $baris = json_encode([
        'waktu'   => date('Y-m-d H:i:s'),
        'jenis'   => $jenis,
        'tujuan'  => $tujuan,
        'subjek'  => $subjek,
        'status'  => $status, // terkirim | gagal | tanpa-tujuan | mail-tidak-ada
        'meta'    => $meta,
    ], JSON_UNESCAPED_UNICODE) . "\n";
    @file_put_contents(PORTAL_DIR . '/notify-log.jsonl', $baris, FILE_APPEND | LOCK_EX);
}

/**
 * Kirim email HTML status permintaan ke klien. Best-effort: selalu dicatat di log.
 * Kembalikan status string untuk ditampilkan di admin.
 */
function nmn_email_status_klien(string $emailKlien, string $namaKlien, string $perusahaan, array $req, string $statusLabel, bool $adaPerubahanPesan): string
{
    $subjek = sprintf('[NMN Corporation] Update status %s — %s', (string) ($req['id'] ?? ''), $statusLabel);
    $portal = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'nmncorporation.web.id') . '/portal.php';
    $pesanTim = trim((string) ($req['pesan'] ?? ''));
    $body = '<!DOCTYPE html><html><body style="margin:0;background:#f4f5f7;padding:24px;font-family:Arial,Helvetica,sans-serif;color:#1d2430;">'
        . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e3e6ea;">'
        . '<div style="background:#101623;color:#d8ab55;padding:18px 24px;font-size:15px;font-weight:bold;">PT. NAHARANI MANDALA NIAGA — Portal Klien</div>'
        . '<div style="padding:24px;">'
        . '<p style="margin:0 0 12px;">Kepada Yth. <strong>' . htmlspecialchars($namaKlien) . '</strong> (' . htmlspecialchars($perusahaan) . '),</p>'
        . '<p style="margin:0 0 12px;">Status permintaan <strong>' . htmlspecialchars((string) ($req['id'] ?? '')) . ' — ' . htmlspecialchars((string) ($req['judul'] ?? '')) . '</strong> telah diperbarui oleh tim kami:</p>'
        . '<p style="margin:0 0 16px;"><span style="display:inline-block;background:#101623;color:#d8ab55;padding:8px 16px;border-radius:8px;font-weight:bold;">' . htmlspecialchars($statusLabel) . '</span></p>'
        . ($pesanTim !== '' && $adaPerubahanPesan
            ? '<p style="margin:0 0 16px;padding:12px 16px;background:#eef8f2;border-left:3px solid #42bd80;border-radius:8px;font-size:14px;"><strong>Catatan tim NMN:</strong><br>' . nl2br(htmlspecialchars($pesanTim)) . '</p>'
            : '')
        . '<p style="margin:0 0 16px;font-size:14px;line-height:1.6;">Detail lengkap, dokumen, dan riwayat status dapat Anda pantau kapan pun di portal klien:</p>'
        . '<p style="margin:0 0 20px;"><a href="' . $portal . '" style="display:inline-block;background:#d8ab55;color:#101623;padding:10px 22px;border-radius:8px;text-decoration:none;font-weight:bold;">Masuk Portal Klien</a></p>'
        . '<p style="margin:0;font-size:12.5px;color:#6b7280;line-height:1.6;">Email otomatis dari portal — jangan balas langsung. Hubungi WhatsApp 0838 4900 0708 untuk pertanyaan.<br>PT. Naharani Mandala Niaga — Pengadaan · Konveksi · Logistik</p>'
        . '</div></div></body></html>';

    if ($emailKlien === '') {
        nmn_email_log('status-klien', '', $subjek, 'tanpa-tujuan', ['req' => (string) ($req['id'] ?? '')]);
        return 'tanpa-tujuan';
    }
    if (!filter_var($emailKlien, FILTER_VALIDATE_EMAIL)) {
        nmn_email_log('status-klien', $emailKlien, $subjek, 'gagal', ['alasan' => 'email tidak valid']);
        return 'gagal';
    }
    if (!function_exists('mail')) {
        nmn_email_log('status-klien', $emailKlien, $subjek, 'mail-tidak-ada');
        return 'mail-tidak-ada';
    }
    $ok = @mail(
        $emailKlien,
        $subjek,
        $body,
        implode("\r\n", [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: NMN Corporation <' . nmn_email_from() . '>',
            'X-Mailer: NMN-Portal',
        ])
    );
    nmn_email_log('status-klien', $emailKlien, $subjek, $ok ? 'terkirim' : 'gagal', ['req' => (string) ($req['id'] ?? '')]);
    return $ok ? 'terkirim' : 'gagal';
}

/** Notifikasi ke tim NMN saat klien mengunggah dokumen (dipanggil dari proses-portal-upload.php). */
function nmn_email_upload_tim(string $user, string $perusahaan, array $dok): void
{
    $subjek = sprintf('[Portal NMN] %s mengunggah dokumen untuk %s', $perusahaan, (string) ($dok['permintaan'] ?? ''));
    $body = '<p><strong>' . htmlspecialchars($perusahaan) . '</strong> (akun ' . htmlspecialchars($user) . ') mengunggah dokumen di portal:</p>'
        . '<ul><li>File: ' . htmlspecialchars((string) ($dok['nama_asli'] ?? '')) . '</li>'
        . '<li>Kategori: ' . htmlspecialchars((string) ($dok['kategori'] ?? '')) . '</li>'
        . '<li>Permintaan: ' . htmlspecialchars((string) ($dok['permintaan'] ?? '')) . '</li></ul>'
        . '<p>Periksa di portal admin: https://' . ($_SERVER['HTTP_HOST'] ?? 'nmncorporation.web.id') . '/admin-dashboard.php</p>';
    $tujuan = nmn_email_from();
    if (!function_exists('mail')) {
        nmn_email_log('upload-tim', $tujuan, $subjek, 'mail-tidak-ada', ['user' => $user]);
        return;
    }
    $ok = @mail($tujuan, $subjek, $body, implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: NMN Portal <' . $tujuan . '>',
    ]));
    nmn_email_log('upload-tim', $tujuan, $subjek, $ok ? 'terkirim' : 'gagal', ['user' => $user]);
}

// ── Riwayat perubahan status (catatan kerja terdokumentasi — Langkah 34) ─
function nmn_riwayat_tambah(array &$req, string $statusLama, string $statusBaru, string $pesan): void
{
    $req['riwayat'] = $req['riwayat'] ?? [];
    array_unshift($req['riwayat'], [
        'waktu'       => date('Y-m-d H:i:s'),
        'status_dari' => $statusLama,
        'status_ke'   => $statusBaru,
        'pesan'       => $pesan,
        'oleh'        => 'tim NMN',
    ]);
    if (count($req['riwayat']) > 20) {
        $req['riwayat'] = array_slice($req['riwayat'], 0, 20);
    }
}
