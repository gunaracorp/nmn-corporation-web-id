<?php
/**
 * v3.0.4 — /artikel/ tanpa slug -> daftar artikel ada di /blog/
 */
declare(strict_types=1);
header('Location: /blog/', true, 301);
exit;
