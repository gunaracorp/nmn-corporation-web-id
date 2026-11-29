<?php
/**
 * v3.0.4 — Redirect 301: artikel.php?slug=X -> /artikel/X/
 * Slug tak dikenal / tanpa slug -> /blog/
 */
declare(strict_types=1);
require __DIR__ . '/includes/functions.php';
$blog = require __DIR__ . '/includes/content-blog.php';
$slug = clean_text($_GET['slug'] ?? '', 80);
$ok = false;
foreach ($blog as $a) {
    if (hash_equals((string) $a['slug'], $slug)) { $ok = true; break; }
}
header('Location: ' . ($ok ? '/artikel/' . rawurlencode($slug) . '/' : '/blog/'), true, 301);
exit;
