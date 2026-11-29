<?php
/**
 * NMN CORPORATION — Lapisan PHP 8.5 (v3.0)
 * ---------------------------------------------------------------
 * Semua sintaks khusus PHP 8.5 dikumpulkan DI FILE INI supaya:
 *   1. Pemeriksaan versi di functions.php (ber-sintaks 8.0) sempat
 *      berjalan dan menampilkan pesan ramah di PHP lama, sebelum
 *      file ini dikompilasi;
 *   2. Mudah diaudit — inilah satu-satunya berkas yang butuh 8.5.
 *
 * Fitur PHP 8.5 yang dipakai:
 *   • Pipe operator  |>   — rantai transformasi tanpa variabel sementara
 *   • array_first()/array_last() — pembacaan ujung array yang jelas
 *   • Atribut #[\NoDiscard] — nilai balik WAJIB dipakai; PHP memperingatkan
 *     bila hasilnya diabaikan (mencegah lupa cek gagal/sukses)
 * ---------------------------------------------------------------
 */

declare(strict_types=1);

/* ── Sanitasi teks bebas — pipe operator ─────────────────────────── */
function clean_text(?string $s, int $max = 2000): string
{
    return ($s ?? '')
        |> (fn($v) => str_replace(["\r", "\0"], '', $v))
        |> trim(...)
        |> (fn($v) => mb_substr($v, 0, $max));
}

/* ── Format tanggal Indonesia — pipe operator ────────────────────── */
function tgl_id(string $ymd): string
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($ymd . ' 00:00:00');
    return $t !== false
        ? $t
            |> (fn($ts) => date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts))
        : htmlspecialchars($ymd, ENT_QUOTES, 'UTF-8');
}

/* ── Estimasi waktu baca artikel — pipe operator ─────────────────── */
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

    /* Catatan: pipe |> mengikat lebih rapat daripada ?? — operand kiri
       wajib dibungkus kurung agar null-coalescing dievaluasi lebih dulu.
       PHP tidak memiliki partial application, jadi fungsi yang butuh
       argumen tambahan dibungkus closure eksplisit. */
    return ($artikel['body'] ?? [])
        |> (fn(array $blok) => array_map($flatten, $blok))
        |> (fn(array $bagian) => implode(' ', $bagian))
        |> (fn($s) => strip_tags($s))
        |> (fn($teks) => max(1, (int) ceil(str_word_count($teks) / 180)));
}

/* ── Verifikasi CSRF — hasil TIDAK boleh dibuang ─────────────────── */
#[\NoDiscard]
function csrf_check(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}

/* ── Batas pesan per IP — hasil TIDAK boleh dibuang ──────────────── */
#[\NoDiscard]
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

/* ── Simpan pesan kontak (cadangan bila mail() gagal) ────────────── */
#[\NoDiscard]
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
