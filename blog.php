<?php
/**
 * v3.0.4 — Redirect 301: blog.php -> /blog/ (query ?kat dipertahankan)
 */
declare(strict_types=1);
$qs = $_SERVER['QUERY_STRING'] ?? '';
header('Location: /blog/' . ($qs !== '' ? '?' . $qs : ''), true, 301);
exit;
