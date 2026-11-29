<?php
/**
 * robots.txt dinamis — mendeteksi host otomatis.
 * Diakses melalui /robots.txt (dipetakan oleh .htaccess).
 */
header('Content-Type: text/plain; charset=UTF-8');
$scheme = 'https';
$host   = preg_replace('/[^a-z0-9\.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /storage/\n";
echo "Disallow: /includes/\n";
echo "\nSitemap: {$scheme}://{$host}/sitemap.xml\n";
