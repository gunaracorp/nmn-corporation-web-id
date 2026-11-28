# Changelog — Website NMN Corporation

## v1.1.0 — Fase B: Konten & Kredibilitas (Langkah 10–18, Siklus S-4–S-6)
Tanggal: 28 November 2026

### Ditambahkan
- **Studi Kasus** (`studi-kasus.php`) — kartu alur kerja terstruktur per jenis kegiatan
  (situasi → alur → hasil), konten dari `includes/content-studi-kasus.php`.
  *(Langkah 10)*
- **Portofolio Keluaran** (`portofolio.php`) — galeri jenis deliverable (peta referensi,
  shapefile, berkas AMDALNET, kajian tata ruang, arsip, peta jalan) dengan ilustrasi SVG
  dekoratif. *(Langkah 11)*
- **Tim & Bidang Keahlian** (`tim.php`) — struktur kompetensi 6 unit kerja tanpa profil
  fiktif bernama. *(Langkah 12)*
- **Blog Edukasi tanpa database** (`blog.php` + `artikel.php?slug=…`) — 4 artikel:
  cara mengurus NIB via OSS-RBA (PP 28/2025), perbedaan SPPL/UKL-UPL/AMDAL (PP 22/2021),
  KKPR & tata ruang, serta panduan teknis shapefile AMDALNET — fakta regulasi diverifikasi.
  Filter kategori, waktu baca, prev/next, artikel terkait. *(Langkah 13)*
- **Brosur digital PDF 1 halaman per pilar layanan** (6 berkas, vektor, 720px, navy-gold)
  di `assets/brosur/` + tombol unduh pada tiap kartu layanan & strip unduhan di halaman
  portofolio. Sumber HTML disertakan di `download/brosur/`. *(Langkah 17)*
- **Seksi Testimoni** di beranda — slot kartu siap pakai, menunggu ulasan klien asli
  berizin. *(Langkah 18)*
- **SEO on-page & data terstruktur** *(Langkah 14 & 16)*: JSON-LD `FAQPage`,
  `ItemList` (Layanan), `Article`, `Blog`, dan `BreadcrumbList` pada seluruh halaman;
  canonical + Open Graph per halaman; `og:type article` untuk artikel.
- **Sitemap dinamis diperluas** — 14 URL: 5 halaman + anchor + 4 artikel blog dengan
  `lastmod` tanggal terbit artikel.

### Diperbaiki
- `minute_baca()` aman untuk blok bertingkat (bug "Array to string conversion" ditemukan
  lewat inspeksi visual dan diperbaiki).
- Navigasi header/footer mendukung tautan antarhalaman (bukan hanya anchor).

### Catatan konten (WAJIB dibaca pemilik)
- Entri **studi kasus** dan **slot testimoni** saat ini adalah *contoh alur/tampilan*
  dengan badge terlihat — **wajib diganti data & izin klien nyata** sebelum kampanye
  promosi (lihat komentar di `includes/content-studi-kasus.php` dan
  `includes/content-testimoni.php`).
- Langkah **15 (Google Business Profile)** bersifat administratif di luar kode:
  daftarkan di business.google.com menggunakan alamat Head Office Botanica, Bandung.

## v1.0.0 — Peluncuran (Langkah 1–9, Fase A)
Tanggal: 27 November 2026
- Landing page futuristik navy–gold, PHP 8.0+ murni tanpa build step
- Form kontak: CSRF, honeypot, rate limit, cadangan JSONL privat
- SEO dasar: JSON-LD Organization, OG, sitemap/robots dinamis, 404 khusus
- Infrastruktur deploy: workflow GitHub Actions FTPS, `.cpanel.yml`, webhook rsync
- Roadmap publik 99 langkah (11 fase, upgrade tiap 3 hari)
