<?php
/**
 * NMN CORPORATION — Handler Form Kontak
 * POST → validasi → simpan (storage/) + notifikasi email (opsional) → redirect.
 */

require __DIR__ . '/includes/functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /index.php#kontak');
    exit;
}

// Anti-bot: honeypot terisi → pura-pura sukses (bot dilempar pulang)
if (!empty($_POST['website'])) {
    header('Location: /index.php?status=sukses#kontak');
    exit;
}

if (!csrf_check($_POST['csrf'] ?? null)) {
    header('Location: /index.php?status=gagal#kontak');
    exit;
}

if (!rate_limit_ok((int) cfg('form.max_per_ip', 5))) {
    header('Location: /index.php?status=gagal#kontak');
    exit;
}

$nama    = clean_text($_POST['nama'] ?? '', 100);
$telepon = clean_text($_POST['telepon'] ?? '', 25);
$email   = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: '';
$layanan = clean_text($_POST['layanan'] ?? '', 120);
$pesan   = clean_text($_POST['pesan'] ?? '', 2000);
$ip      = $_SERVER['REMOTE_ADDR'] ?? '';
$waktu   = date('Y-m-d H:i:s');

// Validasi server-side
$ok = $nama !== '' && $telepon !== '' && $layanan !== '' && $pesan !== '';
if (!$ok) {
    header('Location: /index.php?status=gagal#kontak');
    exit;
}

$msg = [
    'waktu'   => $waktu,
    'nama'    => $nama,
    'telepon' => $telepon,
    'email'   => $email,
    'layanan' => $layanan,
    'pesan'   => $pesan,
    'ip'      => $ip,
];

$saved = cfg('form.store') ? store_message($msg) : true;

// Notifikasi email ke pemilik situs (bila alamat tujuan sudah diisi di config).
// Catatan: email hanyalah notifikasi bonus — pesan selalu tersimpan di storage/,
// sehingga kegagalan sendmail di server TIDAK boleh membuat pengunjung terima "gagal".
$mailed = true;
if (cfg('form.notify') && ($to = cfg('contact.email'))) {
    $subject = '[NMN Website] Permintaan Penawaran — ' . $nama;
    $body    = "Permintaan penawaran baru dari website PT. Naharani Mandala Niaga\n\n"
        . "Waktu   : {$waktu}\n"
        . "Nama    : {$nama}\n"
        . "Telepon : {$telepon}\n"
        . "Email   : " . ($email ?: '-') . "\n"
        . "Layanan : {$layanan}\n\n"
        . "Pesan:\n{$pesan}\n\n"
        . "IP: {$ip}";
    $headers = implode("\r\n", [
        'From: NMN Website <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '>',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion(),
    ]);
    $mailed = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

// Auto-responder ke pengunjung (bila mengisi email) — bukti terima + ekspektasi jelas
// (roadmap Fase C). Kegagalan kirim tidak memengaruhi status form.
if ($email !== '' && cfg('form.autoreply', true)) {
    $host    = $_SERVER['HTTP_HOST'] ?? 'www.nmncorporation.web.id';
    $waLines = [];
    foreach (cfg('contact.whatsapp_list', []) as $waRow) {
        $waLines[] = '- ' . ($waRow['label'] ?? 'WhatsApp') . ': ' . ($waRow['tampil'] ?? '');
    }
    $arSubject = 'Terima kasih, ' . $nama . ' — permintaan Anda sudah kami terima';
    $arBody    = "Halo {$nama},\n\n"
        . "Terima kasih sudah menghubungi PT. Naharani Mandala Niaga.\n"
        . "Permintaan Anda untuk kebutuhan \"{$layanan}\" sudah masuk antrean kami dan\n"
        . "quotation resmi akan dikirim maksimal 1x24 jam kerja.\n\n"
        . "Sementara menunggu, silakan pakai materi gratis kami:\n"
        . "- Checklist Pengadaan 12 Poin:\n  https://{$host}/assets/unduh/Checklist-Pengadaan-12-Poin-NMN.pdf\n"
        . "- Brosur lengkap layanan:\n  https://{$host}/assets/unduh/Brosur-Lengkap-NMN-Corporation.pdf\n\n"
        . "Butuh jawaban cepat? WhatsApp kami:\n"
        . implode("\n", $waLines) . "\n\n"
        . "Salam hangat,\n"
        . "PT. Naharani Mandala Niaga — Pengadaan, Konveksi & Logistik\n"
        . "https://{$host}";
    $arHeaders = implode("\r\n", [
        'From: PT. Naharani Mandala Niaga <no-reply@' . $host . '>',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion(),
    ]);
    @mail($email, '=?UTF-8?B?' . base64_encode($arSubject) . '?=', $arBody, $arHeaders);
}

// Status sukses = pesan berhasil tersimpan (bisa dibaca dari storage/ atau panel file).
header('Location: /index.php?status=' . ($saved ? 'sukses' : 'gagal') . '#kontak');
exit;
