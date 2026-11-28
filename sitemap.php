<?php
/**
 * Sitemap dinamis — mendeteksi host secara otomatis.
 * Diakses melalui /sitemap.xml (dipetakan oleh .htaccess).
 */
header('Content-Type: application/xml; charset=UTF-8');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'https';
$host   = preg_replace('/[^a-z0-9\.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
$base   = $scheme . '://' . $host;

$pages = ['', '#layanan', '#proses', '#keunggulan', '#faq', '#kontak'];
$today = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $p) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($base . '/index.php' . $p, ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . $today . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo ($p === '') ? "    <priority>1.0</priority>\n" : "    <priority>0.8</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
