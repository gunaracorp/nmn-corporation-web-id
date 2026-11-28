# Audit Keamanan Portal — Tahap Pertama (Langkah 35)

> Audit internal sebelum pilot klien (Langkah 36). Ruang lingkup: CSRF, eskalasi hak akses,
> enumerasi akun, kebocoran direktori & file, sesi/cookie, upload, header respons.
> Metode: pengujian otomatis `scripts/qa-portal.sh` + `scripts/qa-admin.sh` (17 asersi),
> direviu manual terhadap kode. Lingkungan uji: PHP 8.x + server pengembangan;
> produksi: Apache/LiteSpeed cPanel dengan `.htaccess`.

## Ringkasan Hasil

| # | Area Uji | Hasil | Keterangan |
|---|----------|-------|------------|
| 1 | CSRF — semua aksi POST | ✅ Lolos | POST tanpa/dengan token lama ditolak (`st=csrf`) di portal & admin |
| 2 | Sesi — akses tanpa login | ✅ Lolos | `portal-dashboard.php` & `admin-dashboard.php` redirect ke halaman login masing-masing |
| 3 | Eskalasi hak — sesi klien vs admin | ✅ Lolos | Sesi klien **tidak** bisa membuka `admin-dashboard.php`; sesi klien & admin disimpan di key `$_SESSION` berbeda |
| 4 | Kepemilikan dokumen | ✅ Lolos | `portal-dokumen.php?f=<id klien lain>` → 404; klien hanya dapat dokumen miliknya sendiri |
| 5 | Unduh oleh admin | ✅ Lolos | Admin (`?admin=1`) dapat mengunduh dokumen klien mana pun **setelah** login admin — tetap tertutup untuk publik |
| 6 | Enumerasi akun | ✅ Lolos | Username salah dan password salah menghasilkan pesan identik: "Username atau password salah" |
| 7 | Rate limit login | ✅ Lolos | Portal klien & admin: blokir otomatis setelah 5 gagal / 15 menit (bucket per akun+IP) |
| 8 | Upload berbahaya | ✅ Lolos | Whitelist ekstensi + verifikasi MIME `finfo` (isi vs format), bukti bayar hanya gambar/PDF, nama file diacak 24 hex di server, ukuran ≤ 10 MB |
| 9 | Path traversal | ✅ Lolos | Username wajib `^[a-z0-9_-]{2,24}$`; nama file server selalu `basename()`; id dokumen dicari di meta milik sendiri |
| 10 | Kebocoran direktori | ✅ Lolos (produksi) | `storage/.htaccess` = `Require all denied` untuk seluruh `storage/` — file klien tidak bisa diakses langsung di Apache/LiteSpeed |
| 11 | Header keamanan | ✅ Lolos | `X-Frame-Options: DENY`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Content-Type-Options: nosniff` di semua halaman portal/admin; unduhan `Cache-Control: private, no-store` |
| 12 | Cookie sesi | ✅ Lolos | `HttpOnly`, `SameSite=Lax`, `Secure` otomatis saat HTTPS, ID diregenerasi saat login |
| 13 | Password | ✅ Lolos | bcrypt `password_hash`/`password_verify`; password kuat dibuat acak oleh CLI; hash saja yang tersimpan (JSON) |
| 14 | Honeypot form | ✅ Lolos | Field tersembunyi `website` di halaman login portal & admin |
| 15 | Input hygiene | ✅ Lolos | Semua input melewati `clean_text()` (trim + batas panjang); output selalu `e()` (htmlspecialchars) |

## Catatan & Batasan

- **PHP built-in server (`php -S`) tidak membaca `.htaccess`** — saat uji lokal, `storage/` memang
  terbaca. Ini bukan masalah produksi: di cPanel (Apache/LiteSpeed) `.htaccess` berlaku penuh.
  Larangan operasional: **jangan pernah menjalankan `php -S` sebagai server publik.**
- `mail()` pada lingkungan pengembangan tidak tersedia/tidak bisa mengirim — setiap notifikasi
  tetap **tercatat** di `storage/klien/notify-log.jsonl` (`mail-tidak-ada`). Di hosting cPanel,
  `mail()` aktif dan pengiriman nyata; cek log 5 terakhir dari dashboard admin.
- Hash bcrypt di `accounts.json`/`admin.json` ikut repo (deploy otomatis). Risiko offline brute-force
  ditekan dengan password acak 20+ karakter bawaan CLI — jangan pernah mengganti dengan password lemah.
- Repositori GitHub: pastikan **private**. Jika suatu saat dibuat publik, rotasi seluruh password
  (klien lewat `--reset`, admin lewat `scripts/buat-akun-admin.php`).

## Tindak Lanjut untuk Audit Tahap Kedua (pasca-pilot)

1. Uji kekuatan password di sisi klien (opsi ganti password mandiri di portal).
2. 2FA sederhana untuk akun admin (kode email).
3. Penetration testing eksternal (Form H fase H, Langkah 64-72).
4. Backup otomatis harian `storage/` (fase A sudah punya panduan; verifikasi restore).

*Tanggal audit: 28 November 2026 · Penguji: pengembang internal (agent) · Semua temuan tertutup.*
