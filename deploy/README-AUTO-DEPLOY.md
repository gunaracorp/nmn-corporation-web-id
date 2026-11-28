# Auto-Deploy GitHub → cPanel (ala Vercel)

> **Ya, bisa!** Bedanya dengan Vercel: shared hosting tidak bisa menjalankan "build" di server,
> tetapi website ini **100% PHP murni tanpa build step** — jadi sinkronisasi berkas saja sudah
> sama persis pengalamannya: `git push` → website berubah dalam 1–2 menit.

Ada **3 metode**. Pilih satu (Metode 1 paling mirip Vercel dan paling disarankan).

---

## Metode 1 — GitHub Actions + FTPS  ⭐ (Direkomendasikan)

Push ke GitHub → Actions otomatis mengunggah seluruh perubahan ke hosting via FTPS.
Sudah disiapkan sebagai `.github/workflows/deploy.yml` di repo ini.

### Sekali disetel (± 5 menit):

1. **Cari kredensial FTP di cPanel**
   - cPanel → **FTP Accounts** → pakai akun utama hosting Anda
     (username sama dengan username cPanel, contoh `nmnuser`).
   - **FTP_SERVER** = alamat server FTP dari surat/welcome email hosting Anda
     (contoh: `server.juraganwebsite.net` atau `ftp.nmn-corporation.web.id`).
   - Coba dulu **FTPS (port 21, eksplisit TLS)** — mayoritas hosting mendukung.

2. **Masukkan 3 Secret ke GitHub**
   Buka repo → **Settings → Secrets and variables → Actions → New repository secret**:

   | Nama Secret     | Isi                                    |
   |-----------------|----------------------------------------|
   | `FTP_SERVER`    | alamat server FTP (tanpa `ftp://`)     |
   | `FTP_USERNAME`  | username FTP/cPanel                    |
   | `FTP_PASSWORD`  | password FTP                           |

3. **Selesai.** Selanjutnya setiap `git push` ke `main` memicu deploy otomatis.
   Pantau hasilnya di tab **Actions** pada repo (log per langkah).

### Jika upload gagal, periksa urutan ini:
- `server-dir` salah → coba ganti `/public_html/` menjadi path lengkap
  `/home/USERNAME/public_html/` (ada di `deploy.yml`, baris `server-dir`).
- FTPS ditolak server → di `deploy.yml` ganti `protocol: ftps` → `ftp`
  (fallback tidak terenkripsi; gunakan hanya sementara).
- Firewall/GitHub IP diblokir hosting → hubungi support hosting Anda
  untuk mengizinkan IP GitHub Actions (rentang 140.82.x / 185.199.x).

---

## Metode 2 — cPanel Git Version Control (bawaan cPanel)

Memakai fitur **Git™ Version Control** milik cPanel + file `.cpanel.yml` (sudah ada di repo).

1. cPanel → **Git™ Version Control** → **Create**:
   - Clone URL: `https://github.com/gunaracorp/nmn-corporation-web-id.git`
   - Repo Path: `repositories/nmn-corporation-web-id`
2. Buka **Manage** → klik **Update from Git** (dengan `.cpanel.yml` di repo,
   cPanel otomatis menyalin berkas ke `public_html` sesuai daftar di file tersebut).
3. Edit `.cpanel.yml` → ganti `USERNAME` dengan username cPanel Anda.
4. Opsional: buat **Cron Job** cPanel tiap 15 menit menjalankan
   `git -C /home/USERNAME/repositories/nmn-corporation-web-id pull` + klik deploy otomatis
   (semia-otomatis tanpa Actions).

**Kekurangan:** deploy dipicu tombol/cron di sisi hosting, bukan saat push.

---

## Metode 3 — Webhook + Git di Server (paling "Vercel")

GitHub memanggil URL rahasia di hosting Anda saat push → server menarik sendiri
perubahan (`git reset --hard`) lalu `rsync` ke `public_html`.

Skrip siap pakai: [`deploy/cpanel-webhook.php`](cpanel-webhook.php) — petunjuk lengkap ada
di komentar file tersebut. Syarat: hosting Anda punya binary `git` + `rsync`
(cek lewat cPanel → Terminal: `which git rsync`).

**Catatan keamanan:** file webhook **jangan diletakkan di `public_html`**
(misal: `/home/USERNAME/deploy-secret.php`), dan ganti `DEPLOY_SECRET`
dengan string acak 32+ karakter.

---

## Perbandingan singkat

| Metode | Otomatis saat push | Butuh | Cocok untuk |
|---|---|---|---|
| 1. Actions + FTPS | ✅ Penuh | 3 secret di GitHub | **Mayoritas kasus — pakai ini** |
| 2. cPanel Git + .cpanel.yml | Semi (tombol/cron) | Fitur Git cPanel | Jika Actions diblokir hosting |
| 3. Webhook + rsync | ✅ Penuh | `git` + `rsync` di hosting | Yang suka kontrol penuh |

---

## Keamanan — WAJIB DIBACA

- **Jangan pernah commit password/token** ke repo. FTP password cukup di *Secrets* GitHub.
- Token GitHub yang pernah dibagikan di tempat publik (termasuk chat) **harus di-revoke**
  di GitHub → Settings → Developer settings → Personal access tokens, lalu buat token baru
  bertipe **fine-grained** dengan akses hanya ke repo tertentu.
- Tambahkan branch protection pada `main` (Settings → Branches) agar deploy
  tidak bisa dipicu commit jahat.
