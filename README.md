# PT. Naharani Mandala Niaga — Website Korporat (v2.0)

**PT. Naharani Mandala Niaga** · Head Office: Botanica, Jl. Dr Djunjunan No. 143-149, GF-C08, Pajajaran, Kec. Cicendo, Kota Bandung, Jawa Barat 40161

Website futuristik berbasis **PHP 8.0+** (direkomendasikan **8.3/8.4** — versi stabil terbaru) yang dirancang khusus untuk **shared hosting**: tanpa Composer, tanpa Node.js, tanpa database, tanpa build step. Bisnis: **perdagangan besar, konveksi & tekstil, serta transportasi** (9 KBLI).

## Fitur (v2.0 — Rebranding Trading, Konveksi & Transportasi)

- Landing page satu-halaman: Beranda, Pilar Bisnis (6 layanan + brosur PDF), Katalog (8 kategori), Proses (5 tahap), Keunggulan + statistik, **Ruang Lingkup KBLI (9 kode resmi)**, Testimoni, FAQ, Kontak
- **Aset brand dari logo resmi** — chip latar gelap, logo full transparan, favicon, og-image; semua URL gambar cache-busting
- **Halaman Pimpinan & Manajemen** — struktur asli (Komisaris, Direktur Utama, 2 Manager) + 4 unit kompetensi
- **Halaman Studi Kasus** — alur kerja terstruktur per jenis kebutuhan (situasi → alur → hasil), tanpa klaim klien fiktif
- **Halaman Portofolio** — galeri jenis keluaran (katalog, dokumen pengadaan, sampling, jadwal distribusi, armada)
- **Blog edukasi tanpa database** — 4 artikel baru (KBLI perdagangan & konveksi, pengadaan ATK, seragam kerja, partner angkutan/rental), filter kategori, artikel terkait
- **4 brosur PDF digital** satu halaman per pilar bisnis (vektor, navy-gold)
- Desain **navy–gold** sesuai branding logo NMN resmi
- Animasi futuristik ringan: aurora, grid, partikel jaringan canvas, orbit 3D, reveal-on-scroll, counter, tilt kartu, ticker istilah — semua menghormati `prefers-reduced-motion`
- Form kontak dengan **CSRF, honeypot anti-bot, rate limit**, notifikasi email opsional + cadangan JSONL di `storage/`
- SEO lengkap: meta per halaman, Open Graph, JSON-LD **Organization + FAQPage + Service + Article + BreadcrumbList**, `sitemap.xml` & `robots.txt` dinamis, halaman 404 khusus
- Keamanan: security headers, proteksi folder privat, sanitasi/escaping menyeluruh
- Kredit footer tetap: **perizinan by PT Top Konsultan Internasional (pusatperizinan.com)** · **design by digiman.id (PT Digital Bisnis Manajemen)** · **hosting by juraganwebsite.web.id**

## Menjalankan Lokal (untuk uji)

```bash
php -S 127.0.0.1:8000
# buka http://127.0.0.1:8000/index.php
```

## Deploy

**Cara manual (5 menit):** lihat **PANDUAN-DEPLOY.txt** — upload zip → extract di `public_html` → pilih PHP 8.3 → selesai.

**Auto-deploy ala Vercel (disarankan):** lihat **deploy/README-AUTO-DEPLOY.md** — sekali disetel, setiap `git push` otomatis tersinkron ke hosting melalui GitHub Actions + FTPS. Workflow sudah siap di `.github/workflows/deploy.yml`; cukup isi 3 secret (`FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`).

## Roadmap

Peta penyempurnaan menjadi super aplikasi dalam **99 langkah / 33 siklus (upgrade tiap 3 hari)** — ringkasan di [ROADMAP.md](ROADMAP.md), dokumen lengkap pada `Roadmap-99-Langkah-NMN-Corporation.docx`. Riwayat rilis: [CHANGELOG.md](CHANGELOG.md) — saat ini **v2.3 (Fase D — Portal Klien v1) selesai**.

## Portal Klien (v1)

Halaman `portal.php` (login) dan `portal-dashboard.php` (dashboard) — klien memantau status permintaan (timeline 7 tahap), mengunggah PO/surat jalan/bukti bayar (maks 10 MB; pdf, gambar, Word, Excel, zip), dan mengunduh dokumen dari folder privat `storage/klien/<user>/dokumen/` (diblokir akses langsung oleh `.htaccess`).

**Kelola akun (CLI di terminal cPanel / lokal):**
- Buat akun: `php scripts/buat-akun-klien.php <username> "Nama Kontak" "PT Perusahaan"` → password kuat tampil sekali.
- Reset password: `php scripts/buat-akun-klien.php <username> --reset`.
- Setelah membuat/mereset akun: `git add -f storage/klien/accounts.json && git commit -m "akun klien <username>" && git push` agar ikut ter-deploy.

**Catatan keamanan:** password disimpan sebagai bcrypt hash; login dibatasi 5 percobaan / 15 menit per akun+IP; semua aksi memakai CSRF token; nama file acak di server. Akun demo `demo` + data contoh tersedia untuk melihat alurnya (ganti/hapus saat sudah tidak diperlukan).

## Edit Konten

Semua teks, layanan, alamat, kontak, FAQ, dan kredit ada di `includes/config.php` — satu file, tanpa menyentuh layout.
