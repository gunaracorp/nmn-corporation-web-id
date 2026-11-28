<?php
/**
 * NMN CORPORATION — Fungsi Bantu
 * Kompatibel PHP 8.0 – 8.4 (direkomendasikan 8.3+)
 */

declare(strict_types=1);

// Bootstrap: muat konfigurasi sekali, siapkan sesi untuk CSRF.
if (!defined('NMN_CONFIG')) {
    define('NMN_CONFIG', true);
    $GLOBALS['NMN'] = require __DIR__ . '/config.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'use_strict_mode' => true,
        ]);
    }
}

/** Konfigurasi global. */
function cfg(string $path, mixed $default = null): mixed
{
    $node = $GLOBALS['NMN'] ?? null;
    foreach (explode('.', $path) as $key) {
        if (!is_array($node) || !array_key_exists($key, $node)) {
            return $default;
        }
        $node = $node[$key];
    }
    return $node;
}

/** Escape output HTML (aman XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL aset dengan cache-busting berbasis waktu modifikasi file. */
function asset(string $path): string
{
    $file = dirname(__DIR__) . $path; // includes/.. = root proyek
    $v = is_file($file) ? filemtime($file) : time();
    return e($path) . '?v=' . $v;
}

/** Token CSRF sekali pakai per sesi. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}

/** Batas pesan per IP (penyimpan file sederhana, tanpa DB). */
function rate_limit_ok(int $maxPerHour = 5): bool
{
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $file  = $dir . '/ratelimit-' . date('YmdH') . '.json';
    $ip    = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $data  = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    $now   = time();
    $data  = array_filter($data, fn($ts) => ($now - (int) $ts) < 3600 && is_int($ts));
    $mine  = $data[$ip] ?? [];
    $mine  = array_values(array_filter($mine, fn($ts) => ($now - (int) $ts) < 3600 && is_int($ts)));
    if (count($mine) >= $maxPerHour) {
        return false;
    }
    $mine[] = $now;
    $data[$ip] = $mine;
    @file_put_contents($file, json_encode($data), LOCK_EX);
    return true;
}

/** Simpan pesan kontak sebagai baris JSON di storage/ (cadangan bila mail() gagal). */
function store_message(array $msg): bool
{
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $file = $dir . '/pesan-' . date('Y-m') . '.jsonl';
    $line = json_encode($msg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return $line !== false && (bool) @file_put_contents($file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}

/** Sanitasi sederhana teks bebas. */
function clean_text(?string $s, int $max = 2000): string
{
    $s = str_replace(["\r", "\0"], '', trim((string) $s));
    return mb_substr($s, 0, $max);
}

/** Ikon SVG layanan (stroke gold, gaya teknis-futuristik). */
function service_icon(string $key): string
{
    $icons = [
        'license' => '<path d="M7 3h8l4 4v14a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/><path d="M15 3v4h4"/><circle cx="10.5" cy="12.5" r="2.2"/><path d="M10.5 14.7v3.1l1.8-1.1 1.8 1.1v-3.1"/>',
        'map'     => '<path d="M3 6.5 9 4l6 2.5L21 4v13.5L15 20l-6-2.5L3 20z"/><path d="M9 4v13.5M15 6.5V20"/>',
        'leaf'    => '<path d="M5 19c0-8 5-13 15-13 0 10-5 14-11 14a4.7 4.7 0 0 1-4-1z"/><path d="M5 19c3-5 7-8 11-10"/>',
        'cloud'   => '<path d="M7 18a4 4 0 0 1-.6-7.95A5.5 5.5 0 0 1 17.1 8.6 3.7 3.7 0 0 1 17 18z"/><path d="M12 11.5V17M9.7 13.5 12 11.2l2.3 2.3"/>',
        'pin'     => '<path d="M12 21s-6.5-5.4-6.5-10a6.5 6.5 0 0 1 13 0c0 4.6-6.5 10-6.5 10z"/><circle cx="12" cy="10.5" r="2.3"/><path d="M3.5 21h17"/>',
        'chart'   => '<circle cx="12" cy="12" r="8.5"/><path d="M12 12l3.5-5.5M12 12l-4 3"/><path d="M12 3.5v2M20.5 12h-2M12 20.5v-2M3.5 12h2"/>',
    ];
    $svg = $icons[$key] ?? $icons['chart'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $svg . '</svg>';
}

/** WhatsApp link (wa.me) jika nomor terisi. */
function wa_link(): ?string
{
    $wa = preg_replace('/\D+/', '', (string) cfg('contact.whatsapp', ''));
    return $wa !== '' ? 'https://wa.me/' . $wa : null;
}

/** Tahun berjalan untuk copyright. */
function nmn_year(): string
{
    return date('Y');
}

/** Format tanggal Indonesia: "2026-11-05" → "5 November 2026". */
function tgl_id(string $ymd): string
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($ymd . ' 00:00:00');
    return $t !== false
        ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t)
        : e($ymd);
}

/** Estimasi waktu baca artikel (menit) dari panjang isi. */
function minute_baca(array $artikel): int
{
    $flatten = function (mixed $node) use (&$flatten): string {
        if (!is_array($node)) {
            return ' ' . (string) $node;
        }
        $out = '';
        foreach ($node as $child) {
            $out .= $flatten($child);
        }
        return $out;
    };
    $teks = '';
    foreach ($artikel['body'] ?? [] as $b) {
        $teks .= $flatten($b);
    }
    return max(1, (int) ceil(str_word_count(strip_tags($teks)) / 180));
}
