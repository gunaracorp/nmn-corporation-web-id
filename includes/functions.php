<?php
/**
 * NMN CORPORATION — Fungsi Bantu (v3.0)
 * MENGGUNAKAN PHP 8.5 — fitur inti (pipe operator, array_first(),
 * #[\NoDiscard]) dipusatkan di includes/php85.php.
 */

declare(strict_types=1);

// ── Lapisan tahan-banting: polyfill mbstring (v3.0.2) ────────────────
// Bila ekstensi mbstring belum diaktifkan di hosting, PHP MATI mendadak
// ("Call to undefined function mb_strtolower()") di tengah halaman —
// gejalanya halaman terpotong / preloader tak pernah selesai.
// Teks situs ini (Bahasa Indonesia) praktis ASCII, jadi fallback berikut
// menjaga halaman tetap UTUH. Begitu mbstring diaktifkan di panel,
// fungsi asli yang lebih pintar (Unicode penuh) otomatis dipakai.
if (!function_exists('mb_strtolower')) {
    function mb_strtolower(string $string, ?string $encoding = null): string
    {
        return strtolower($string);
    }
}
if (!function_exists('mb_substr')) {
    function mb_substr(string $string, int $start, ?int $length = null, ?string $encoding = null): string
    {
        return $length === null ? substr($string, $start) : substr($string, $start, $length);
    }
}

// ── Pemeriksaan versi (sintaks 8.0 agar pesan ramah sempat tampil
//    di PHP lama, sebelum berkas ber-sintaks 8.5 dikompilasi) ──────
if (PHP_VERSION_ID < 80500) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit(
        "Website ini membutuhkan PHP 8.5 atau lebih baru.\n" .
        "Versi terpasang: " . PHP_VERSION . "\n" .
        "Di cPanel: pilih 'Select PHP Version' → PHP 8.5 (atau MultiPHP Manager).\n"
    );
}

require __DIR__ . '/php85.php';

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
    $clean = '/' . ltrim($path, '/');   // v3.0.5: selalu root-relative — aman di /tim/, /blog/, dst.
    $file  = dirname(__DIR__) . $clean; // includes/.. = root proyek
    $v     = is_file($file) ? filemtime($file) : time();
    return e($clean) . '?v=' . $v;
}

/** Lokasi file aset di sistem berkas (v3.0.6) — selalu di-resolve ke root proyek,
 *  apa pun folder file pemanggil, sehingga cocok dengan path root-relative di data array. */
function asset_file(string $path): string
{
    return dirname(__DIR__) . '/' . ltrim($path, '/');
}

/** Token CSRF sekali pakai per sesi. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Ikon SVG layanan (stroke gold, gaya teknis-futuristik). */
function service_icon(string $key): string
{
    $icons = [
        // ── v2.0: ikon pilar bisnis & katalog ──
        'atk'   => '<path d="M5 19 15.5 8.5m0 0 2-2a1.8 1.8 0 0 1 2.6 2.6l-2 2m-2.6-2.6L5.5 19.5 4 20l.5-1.5z"/><path d="M13.5 6.5 17.5 10.5"/><path d="M4 22h16"/><path d="M8 16h6"/>',
        'tools' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 4.6L3.5 16.7a2 2 0 1 0 2.8 2.8l5.8-5.8a4 4 0 0 0 4.6-5.4l-2.6 2.6-2.1-2.1z"/><path d="M17.5 3.5 20.5 6.5"/><path d="M19 13.5a5.5 5.5 0 0 1-1.6 3.9"/>',
        'shirt' => '<path d="M8 4a4 4 0 0 0 8 0"/><path d="m8 4-4 2.5 1.8 4L8 9.5V20h8V9.5l2.2 1 1.8-4L16 4"/><path d="M12 12v2"/><path d="M10 14h4"/>',
        'gift'  => '<path d="M4 10h16v11H4z"/><path d="M4 10V7h16v3M12 7v14"/><path d="M12 7s-1-4-4-4a2 2 0 0 0 0 4M12 7s1-4 4-4a2 2 0 0 1 0 4"/><path d="M4 14h16"/>',
        'truck' => '<path d="M2.5 6h11v10h-11z"/><path d="M13.5 9.5H18l3 3.5v3h-7.5"/><circle cx="7" cy="18.5" r="1.8"/><circle cx="16.8" cy="18.5" r="1.8"/><path d="M8.8 18.5h6.2M2.5 18.5h2.7"/><path d="M5.5 9.5h5M5.5 12.5h5"/>',
        'car'   => '<path d="M5 11l1.4-4.2A2 2 0 0 1 8.3 5.5h7.4a2 2 0 0 1 1.9 1.3L19 11"/><path d="M4 11h16a1 1 0 0 1 1 1v4h-2.2M3 16v-4a1 1 0 0 1 1-1"/><path d="M3 16h2.2M18.8 16H21v-1.4"/><circle cx="7.2" cy="16.5" r="1.8"/><circle cx="16.8" cy="16.5" r="1.8"/><path d="M9 16.5h6"/><path d="M5.5 11 6 9.5h12l.5 1.5"/>',
        'desk'  => '<path d="M3 5.5h18v11H3z"/><path d="M9 20.5h6M12 16.5v4"/><path d="M6.5 8.5h7M6.5 11h4.5"/>',
        'broom' => '<path d="M13.5 4.5 9 9m0 0 3.5 3.5"/><path d="M9 9 4.5 13.5c-1 1-1.5 2.8-1.5 5 0 .8.7 1.5 1.5 1.5 2.2 0 4-.5 5-1.5L14 14"/><path d="M12.5 11.5 17 16"/><path d="M17.5 8.5 19.5 6.5"/>',
        'gear'  => '<circle cx="12" cy="12" r="3"/><path d="M12 3.5v2.6M12 17.9v2.6M3.5 12h2.6M17.9 12h2.6M6 6l1.8 1.8M16.2 16.2 18 18M18 6l-1.8 1.8M7.8 16.2 6 18"/>',
        // ── legacy (dipakai konten lama/portofolio) ──
        'license' => '<path d="M7 3h8l4 4v14a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/><path d="M15 3v4h4"/><circle cx="10.5" cy="12.5" r="2.2"/><path d="M10.5 14.7v3.1l1.8-1.1 1.8 1.1v-3.1"/>',
        'map'     => '<path d="M3 6.5 9 4l6 2.5L21 4v13.5L15 20l-6-2.5L3 20z"/><path d="M9 4v13.5M15 6.5V20"/>',
        'leaf'    => '<path d="M5 19c0-8 5-13 15-13 0 10-5 14-11 14a4.7 4.7 0 0 1-4-1z"/><path d="M5 19c3-5 7-8 11-10"/>',
        'cloud'   => '<path d="M7 18a4 4 0 0 1-.6-7.95A5.5 5.5 0 0 1 17.1 8.6 3.7 3.7 0 0 1 17 18z"/><path d="M12 11.5V17M9.7 13.5 12 11.2l2.3 2.3"/>',
        'pin'     => '<path d="M12 21s-6.5-5.4-6.5-10a6.5 6.5 0 0 1 13 0c0 4.6-6.5 10-6.5 10z"/><circle cx="12" cy="10.5" r="2.3"/><path d="M3.5 21h17"/>',
        'chart'   => '<circle cx="12" cy="12" r="8.5"/><path d="M12 12l3.5-5.5M12 12l-4 3"/><path d="M12 3.5v2M20.5 12h-2M12 20.5v-2M3.5 12h2"/>',
    ];
    $svg = $icons[$key] ?? $icons['gear'];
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
