# NMN Corporation — Website Korporat (v1.1)

**PT. Naharani Mandala Niaga** · Head Office: Botanica, Jl. Dr Djunjunan No. 143-149, GF-C08, Pajajaran, Kec. Cicendo, Kota Bandung, Jawa Barat 40161

Website futuristik berbasis **PHP 8.0+** (direkomendasikan **8.3/8.4** — versi stabil terbaru) yang dirancang khusus untuk **shared hosting**: tanpa Composer, tanpa Node.js, tanpa database, tanpa build step.

## Fitur (v1.1 — Fase B: Konten & Kredibilitas)

- Landing page satu-halaman: Beranda, Layanan (6 pilar + brosur PDF), Proses (5 tahap), Keunggulan + statistik, Testimoni, FAQ, Kontak
- **Halaman Studi Kasus** — alur kerja terstruktur per jenis kegiatan (situasi → alur → hasil)
- **Halaman Portofolio** — galeri jenis keluaran (peta, shapefile, berkas AMDALNET) + unduhan brosur
- **Halaman Tim & Keahlian** — struktur kompetensi 6 unit kerja
- **Blog edukasi tanpa database** — 4 artikel regulasi terverifikasi (NIB/OSS-RBA PP 28/2025, SPPL/UKL-UPL/AMDAL, KKPR, shapefile AMDALNET), filter kategori, artikel terkait
- **6 brosur PDF digital** satu halaman per pilar layanan (vektor, navy-gold)
- Desain **navy–gold** sesuai branding logo NMN (orbit emas khas)
- Animasi futuristik ringan: aurora, grid, partikel jaringan canvas, orbit 3D, reveal-on-scroll, counter, tilt kartu, ticker istilah — semua menghormati `prefers-reduced-motion`
- Form kontak dengan **CSRF, honeypot anti-bot, rate limit**, notifikasi email opsional + cadangan JSONL di `storage/`
- SEO lengkap: meta per halaman, Open Graph, JSON-LD **Organization + FAQPage + Service + Article + BreadcrumbList**, `sitemap.xml` & `robots.txt` dinamis (14 URL), halaman 404 khusus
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

Peta penyempurnaan menjadi super aplikasi dalam **99 langkah / 33 siklus (upgrade tiap 3 hari)** — ringkasan di [ROADMAP.md](ROADMAP.md), dokumen lengkap pada `Roadmap-99-Langkah-NMN-Corporation.docx`. Riwayat rilis: [CHANGELOG.md](CHANGELOG.md) — saat ini **v1.1 (Fase B) selesai**.

## Edit Konten

Semua teks, layanan, alamat, kontak, FAQ, dan kredit ada di `includes/config.php` — satu file, tanpa menyentuh layout.
