<?php
/**
 * Sitemap dinamis (cadangan) — alamat bersih v3.0.4.
 * Produksi memakai sitemap.xml statis (mod_rewrite mati di hosting);
 * file ini tetap disinkronkan bila .htaccess berubah.
 */
header('Content-Type: application/xml; charset=UTF-8');

$scheme = 'https';
$host   = preg_replace('/[^a-z0-9\.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
$base   = $scheme . '://' . $host;
$today  = date('Y-m-d');

// Halaman utama & sub halaman (alamat bersih: '' = beranda)
$pages = [
    ['loc' => '',            'priority' => '1.0', 'freq' => 'weekly'],
    ['loc' => 'studi-kasus/', 'priority' => '0.8', 'freq' => 'monthly'],
    ['loc' => 'portofolio/',   'priority' => '0.8', 'freq' => 'monthly'],
    ['loc' => 'tim/',          'priority' => '0.6', 'freq' => 'monthly'],
    ['loc' => 'blog/',         'priority' => '0.8', 'freq' => 'weekly'],
    ['loc' => '#layanan',   'priority' => '0.7', 'freq' => 'monthly'],
    ['loc' => '#katalog',   'priority' => '0.7', 'freq' => 'monthly'],
    ['loc' => '#legalitas', 'priority' => '0.6', 'freq' => 'monthly'],
    ['loc' => '#struktur-organisasi', 'priority' => '0.6', 'freq' => 'monthly'],
    ['loc' => '#proses',    'priority' => '0.7', 'freq' => 'monthly'],
    ['loc' => '#testimoni', 'priority' => '0.6', 'freq' => 'monthly'],
    ['loc' => '#faq',       'priority' => '0.7', 'freq' => 'monthly'],
    ['loc' => '#kontak',    'priority' => '0.8', 'freq' => 'monthly'],
];

// Artikel blog — lastmod mengikuti tanggal terbit artikel
$artikel = require __DIR__ . '/includes/content-blog.php';
usort($artikel, fn(array $a, array $b): int => strcmp($b['date'], $a['date']));

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($pages as $p) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($base . '/' . $p['loc'], ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . $today . "</lastmod>\n";
    echo '    <changefreq>' . $p['freq'] . "</changefreq>\n";
    echo '    <priority>' . $p['priority'] . "</priority>\n";
    echo "  </url>\n";
}

foreach ($artikel as $a) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($base . '/artikel/' . rawurlencode((string) $a['slug']) . '/', ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . e_date((string) $a['date']) . "</lastmod>\n";
    echo "    <changefreq>yearly</changefreq>\n";
    echo "    <priority>0.6</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>';

/** Sanitasi tanggal artikel (fallback hari ini bila format tidak sah). */
function e_date(string $ymd): string
{
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $ymd) ? $ymd : date('Y-m-d');
}
