<?php
/**
 * ═══════════════════════════════════════════════════════════════
 *  NMN CORPORATION — Webhook Deploy untuk cPanel (Metode 3)
 * ═══════════════════════════════════════════════════════════════
 *  GitHub akan memanggil URL ini setiap push ke main, lalu server
 *  MENARIK sendiri perubahan dari GitHub (ala Vercel, versi hemat).
 *
 *  CARA PAKAI:
 *  1. Di cPanel buat "Git Version Control" (clone repo ini) —
 *     repo mendarat di:  /home/USERNAME/repositories/nmn-corporation-web-id
 *  2. Salin file ini ke folder DI LUAR public_html, mis.:
 *     /home/USERNAME/deploy-secret.php
 *  3. Edit CONFIG di bawah (secret, username, path).
 *  4. Di GitHub: Settings → Webhooks → Add webhook
 *       Payload URL : https://domainanda.com/deploy-secret.php
 *                     (atau subdomain khusus bila tak mau di public_html)
 *       Content type: application/json
 *       Secret      : sama dengan CONFIG['secret']
 *       Trigger     : Just the push event
 *
 *  KEAMANAN:
 *  - Secret divalidasi via header X-Hub-Signature-256 (HMAC SHA-256)
 *    atau X-Deploy-Secret (fallback sederhana).
 *  - File ini TIDAK boleh berada di public_html.
 */

declare(strict_types=1);

// ── CONFIG — wajib disesuaikan ────────────────────────────────
const DEPLOY_SECRET   = 'GANTI-DENGAN-RAHASIA-ACAK-PANJANG-32-KARAKTER';
const REPO_DIR        = '/home/USERNAME/repositories/nmn-corporation-web-id';
const BRANCH          = 'main';
const GIT_BIN         = '/usr/local/bin/git';   // cek: which git di Terminal cPanel
const RSYNC_BIN       = '/usr/bin/rsync';       // cek: which rsync (opsional)
const PUBLIC_HTML     = '/home/USERNAME/public_html';

// ── Helper respons JSON ───────────────────────────────────────
function respond(bool $ok, string $msg, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['ok' => $ok, 'message' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── 1) Validasi rahasia ───────────────────────────────────────
$rawBody   = file_get_contents('php://input') ?: '';
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';

if ($signature !== '' && str_starts_with($signature, 'sha256=')) {
    // Jalur aman: HMAC sesuai "Secret" yang diisi di GitHub webhook
    $expected = 'sha256=' . hash_hmac('sha256', $rawBody, DEPLOY_SECRET);
    if (!hash_equals($expected, $signature)) {
        respond(false, 'Signature tidak valid.', 403);
    }
} else {
    // Fallback: query ?secret=... atau header X-Deploy-Secret
    $given = $_SERVER['HTTP_X_DEPLOY_SECRET'] ?? ($_GET['secret'] ?? '');
    if (!hash_equals(DEPLOY_SECRET, (string) $given)) {
        respond(false, 'Akses ditolak.', 403);
    }
}

// ── 2) Tarik versi terbaru dari GitHub ────────────────────────
if (!is_dir(REPO_DIR . '/.git')) {
    respond(false, 'Folder repo tidak ditemukan: ' . REPO_DIR, 500);
}

$commands = [
    'fetch' => sprintf('%s -C %s fetch origin %s 2>&1', escapeshellarg(GIT_BIN), escapeshellarg(REPO_DIR), escapeshellarg(BRANCH)),
    'reset' => sprintf('%s -C %s reset --hard origin/%s 2>&1', escapeshellarg(GIT_BIN), escapeshellarg(REPO_DIR), escapeshellarg(BRANCH)),
];

$log = [];
foreach ($commands as $label => $cmd) {
    exec($cmd, $out, $rc);
    $log[] = $label . ' (rc=' . $rc . '): ' . implode(' | ', array_slice($out, -3));
    if ($rc !== 0) {
        respond(false, 'Git gagal pada tahap ' . $label . '. Detail: ' . end($log), 500);
    }
}

// ── 3) Salin ke public_html (rsync bila ada; tanpa file developmen) ──
if (is_file(RSYNC_BIN)) {
    $sync = sprintf(
        '%s -a --delete --exclude=.git --exclude=.github --exclude=deploy --exclude=.cpanel.yml --exclude=PANDUAN-DEPLOY.txt %s/ %s/ 2>&1',
        escapeshellarg(RSYNC_BIN),
        escapeshellarg(REPO_DIR),
        escapeshellarg(PUBLIC_HTML)
    );
    exec($sync, $out2, $rc2);
    if ($rc2 !== 0) {
        respond(false, 'rsync gagal: ' . implode(' | ', array_slice($out2, -3)), 500);
    }
    $log[] = 'rsync: ok';
} else {
    respond(false, 'rsync tidak tersedia di hosting Anda — gunakan Metode 1 (GitHub Actions FTP) atau Metode 2 (.cpanel.yml).', 500);
}

respond(true, 'Deploy berhasil pada ' . date('Y-m-d H:i:s') . '. ' . implode(' ; ', $log));
