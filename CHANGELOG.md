# Changelog — Website PT. Naharani Mandala Niaga

## v2.4.0 — Fase D Tuntas: Admin Internal, Email Otomatis, Audit & Pilot (Langkah 33-36)
Tanggal: 28 November 2026

### Ditambahkan
- **Langkah 34 — Portal admin internal** (`admin.php` + `admin-dashboard.php` + `admin-aksi.php`): tim NMN mengelola semua klien dari satu panel — perbarui tahap status + catatan kerja per permintaan, buat/hapus permintaan (id otomatis `PM-<tahun>-NNN`, hapus hanya bila tanpa dokumen), kelola email klien, lihat riwayat perubahan & dokumen klien. Sesi admin terpisah dari sesi klien; password diatur via `scripts/buat-akun-admin.php` (bcrypt).
- **Langkah 33 — Notifikasi email otomatis**: setiap perubahan tahap memicu email HTML berformat rapi ke email klien (kop NMN, status baru, catatan tim, tombol masuk portal); klien yang mengunggah dokumen otomatis memicu email ke tim (`contact.email`). Semua pengiriman tercatat di `storage/klien/notify-log.jsonl` dan 5 terakhir tampil di dashboard admin — best-effort via `mail()` hosting.
- **Riwayat perubahan status** per permintaan (maks 20 entri: waktu, dari→ke, catatan) — catatan kerja terdokumentasi, tampil di admin.
- **Langkah 35 — Audit keamanan tahap 1**: 15 area diuji (CSRF, eskalasi hak, enumerasi akun, rate limit, upload, traversal, kebocoran direktori, header, cookie, password) — **semua temuan tertutup**; hardening baru: header `X-Frame-Options`/`Referrer-Policy`/`nosniff` di semua halaman portal & admin. Laporan: `AUDIT-PORTAL.md`.
- **Langkah 36 — Materi pilot**: `PILOT-PORTAL.md` — kriteria 3 klien pilot, template undangan WA, jadwal 2 minggu, 6 KPI, form umpan balik 5 pertanyaan.
- QA: `scripts/qa-admin.sh` (11 kelompok uji) + `scripts/qa-portal.sh` (11 langkah) **semua lulus**.

### Diperbarui
- `portal-dokumen.php` mendukung unduhan oleh admin (`?admin=1`, tetap harus login admin).
- `scripts/buat-akun-klien.php` menerima argumen email ke-4 (opsional) — mengaktifkan notifikasi.
- Dashboard admin menampilkan 5 notifikasi email terakhir.

### Catatan
- Fase D (Langkah 28-36) **selesai** — pilot 3 klien tinggal dieksekusi mengikuti PILOT-PORTAL.md.

## v2.3.0 — Fase D: Portal Klien v1 (Login, Status Berkas, Upload Dokumen)
Tanggal: 28 November 2026

### Ditambahkan
- **Portal Klien** (Langkah 28-32): `portal.php` (login) + `portal-dashboard.php` (dashboard). Klien memantau status permintaan melalui timeline 7 tahap (Permintaan → Penawaran → PO → Produksi/Pengadaan → QC → Distribusi → Selesai), lengkap dengan pesan dari tim NMN dan statistik ringkas.
- **Upload dokumen klien** (Langkah 30-31): PO/kontrak, surat jalan/DO, bukti bayar, dokumen lain — maks 10 MB; whitelist ekstensi + verifikasi MIME finfo; nama file diacak di server.
- **Arsip privat & unduh terlindungi** (Langkah 32): dokumen tersimpan di `storage/klien/<user>/dokumen/` (diblokir `.htaccess`), hanya bisa diunduh via `portal-dokumen.php` setelah login dan hanya milik sendiri. Klien bisa menghapus dokumennya sendiri.
- **Keamanan**: password bcrypt (`password_hash`), rate limit login 5 percobaan/15 menit per akun+IP, CSRF di semua aksi, sesi `HttpOnly/SameSite=Lax` + regenerasi ID saat login, honeypot.
- **Akun & data demo** (`demo`): 2 permintaan contoh + 1 dokumen contoh agar dashboard langsung terlihat hidup; script `scripts/buat-akun-klien.php` untuk membuat/reset akun klien via CLI, `scripts/seed-portal-demo.php` untuk data demo.
- Link "Portal Klien" di footer; README mendapat seksi kelola akun portal.

### Catatan
- `accounts.json` (hash bcrypt) + data demo di-include dari `.gitignore` agar ikut ter-deploy; berkas klien riil tetap lokal.
- QA otomatis 11 langkah lulus: login salah/benar, redirect, isi dashboard, unduh, 404 id palsu, upload, hapus, rate limit.

## v2.2.1 — Foto Direksi Terpasang
Tanggal: 28 November 2026

### Ditambahkan
- Foto resmi 4 pimpinan di halaman Tim: Komisaris Mrs. Nani Yuningsih, Direktur Utama Ms. Na Hari Andazani, Manager Operasional Mr. Ramayandi, Manager Keuangan & Admin Mr. Yadi Edi Sunandar (`assets/img/tim/`, persegi 480×480, 19-24KB, crop bias-atas agar wajah utuh dengan ring emas kartu).
- Senior Konsultan Gugun Gunara tetap placeholder "Foto menyusul" sampai fotonya tersedia.

## v2.2.0 — Fase C Tuntas: Auto-Responder, Lead Magnet & A/B Test
Tanggal: 28 November 2026

### Ditambahkan
- **Auto-responder email** (Langkah 20): pengunjung yang mengisi email di form kontak menerima balasan otomatis — bukti terima, ekspektasi quotation 1×24 jam, link materi gratis, dan 2 kontak WhatsApp. Flag `form.autoreply` di config; kegagalan kirim tidak mengubah status form.
- **Pusat Unduhan** di beranda (seksi baru sebelum Kontak, Langkah 21-22) dengan 2 materi gratis tanpa registrasi:
  - **Checklist Pengadaan 12 Poin** (lead magnet baru, 1 halaman A4, ReportLab + palet cascade) — 12 poin praktis dengan kolom centang: anggaran, spesifikasi, pemilihan vendor, legalitas, quotation, kontrak, QC, arsip, evaluasi, kemitraan.
  - **Brosur Lengkap NMN** — 4 brosur layanan digabung jadi satu PDF (pdfunite).
- **A/B test hero CTA** (Langkah 24): 2 varian — A (Minta Penawaran / Jelajahi Pilar Bisnis) vs B (Konsultasi Gratis Hari Ini / Unduh Starter Kit → seksi unduhan). Penugasan 50:50 via localStorage, varian tercatat di `data-hero-variant` untuk analitik.

### Diperbaiki
- Seluruh Fase C (Langkah 19-27) kini tuntas: WhatsApp (v2.1.0) + auto-responder + lead magnet + A/B test. Siklus berikutnya: Fase D — Portal Klien v1.

## v2.1.0 — Konsultan Perizinan, Backlink Mitra & Widget WhatsApp
Tanggal: 28 November 2026

### Ditambahkan
- **Gugun Gunara** masuk struktur pimpinan (halaman Tim) sebagai **Senior Konsultan Manajemen Bisnis dan Perizinan** — kartu konsultan mitra dengan backlink jaringannya.
- **Blok "Pengurusan Perizinan & Legalitas Usaha"** di beranda (seksi KBLI) dengan backlink ke jaringan konsultan: topkonsultan.web.id, pusatperizinan.com, dan digiman.id.
- **Widget WhatsApp mengambang** di semua halaman: tombol hijau → panel dengan 2 kontak langsung (Direktur Utama 0838 4900 0708, Manager Operasional 0851 8725 8026) lengkap dengan pesan awal otomatis; tutup via ×, Escape, atau klik di luar panel.
- **Slot foto struktur organisasi dikosongkan** (placeholder "Foto menyusul" dengan bingkai putus-putus) — foto personel termasuk konsultan sedang disiapkan; cara unggah ada di `assets/img/tim/README.txt` (key `'foto'` di `includes/content-tim.php`).
- Nav item **"Tim"** agar struktur & konsultan mudah ditemukan; kredit footer kini memuat konsultan perizinan (Gugun Gunara — Top Konsultan).

### Diubah
- Tombol kembali-ke-atas digeser naik agar tidak bertabrakan dengan widget WhatsApp.

## v2.0.1 — Kontak Resmi Aktif
Tanggal: 28 November 2026

### Ditambahkan
- **Kontak langsung terpasang di seluruh situs** — kartu Kontak (beranda) dan footer:
  - WhatsApp **0838 4900 0708** — Direktur Utama, Ms. Na Hari Andazani
  - WhatsApp **0851 8725 8026** — Manager Operasional, Mr. Ramayandi
  - **admin@nmncorporation.web.id** (Umum & Admin — sekaligus tujuan notifikasi form)
  - **info@nmncorporation.web.id** (Informasi & Penawaran)
  - **cs@nmncorporation.web.id** (Keluhan & Layanan Pelanggan)
  - **nmn.corporated@gmail.com** (Gmail cadangan)
- **JSON-LD `contactPoint`** (customer service + sales) untuk keterlihatan kontak di mesin pencari.
- CSS tombol WhatsApp berlabel jabatan + daftar email berlabel peran (responsif).

## v2.0.0 — Rebranding Penuh: Trading, Konveksi & Transportasi (Fase C)
Tanggal: 28 November 2026

### Diubah (rebranding identitas)
- **Identitas situs** menjadi **PT. Naharani Mandala Niaga** dengan posisi jelas:
  *pengadaan, konveksi & logistik* — menggantikan konten konsultan perizinan v1.1.
- **Aset brand diregenerasi dari logo resmi baru** (monogram NMN navy–gold):
  `logo-chip.png` varian latar gelap (huruf navy → putih), `logo-full.png` /
  `logo-transparent.png` warna asli transparan, `favicon.png` + `favicon-192.png`
  (kartu putih rounded), dan `og-image.jpg` baru (kartu putih + tagline).
  Seluruh `<img>` kini memakai `asset()` (cache-busting).
- **Pilar bisnis baru (6 layanan)**: Pengadaan ATK & Perlengkapan Kantor, Peralatan
  Teknik & Safety, Konveksi/Seragam/Tekstil, Souvenir & Merchandise, Angkutan Barang
  & Distribusi, Rental Kendaraan — data-driven dari `config.php`.
- **Ruang Lingkup KBLI resmi** — seksi `#legalitas` di beranda menampilkan 9 kode
  KBLI (KBLI 2020) sesuai dokumen pendirian: 46902, 46100, 14111, 46411, 46412,
  46413, 46414, 46415, 52311 (judul 46411/46412 terverifikasi via OSS/KBLI).
- **Seksi Katalog baru** (`#katalog`) — 8 kategori produk & jasa dengan ikon SVG baru
  (`atk`, `desk`, `broom`, `gift`, `tools`, `gear`, `shirt`, `truck`, `car`).
- **Alur proses** diganti menjadi 5 tahap pengadaan (konsultasi → quotation →
  PO/eksekusi → QC & serah terima → kemitraan).
- **Blog ditulis ulang** — 4 artikel baru sesuai bisnis: memilih KBLI perdagangan &
  konveksi (merujuk 9 KBLI resmi), pengelolaan pengadaan ATK (instansi & korporasi),
  seragam kerja dari kain sampai produksi, checklist memilih partner angkutan/rental.
- **Halaman Tim** menjadi **Pimpinan & Manajemen** — struktur asli perusahaan:
  Komisaris Nani Yuningsih, Direktur Utama Na Hari Andazani, Manager Operasional
  Ramayandi, Manager Keuangan & Admin Yadi Edi Sunandar + 4 unit kompetensi.
- **Studi kasus, portofolio, testimoni** ditulis ulang sesuai pilar baru
  (flag "Contoh Alur"/"Ulasan Contoh" tetap dipertahankan — tanpa klaim fiktif).
- **Brosur PDF diganti total**: 6 brosur perizinan → **4 brosur bisnis** 1 halaman
  (720px, `@page size` tepat, vektor navy-gold) di `assets/brosur/`.
- JSON-LD `knowsAbout` & badge footer disesuaikan; footer copyright tidak lagi
  redundan; judul/deskripsi SEO seluruh halaman diperbarui.

### Diperbaiki
- **Warna CTA nav** — `.nav__links > a` (spesifisitas 0,1,1) menimpa `.btn--gold`;
  ditambah `.nav__links > a.btn { color:#17120a }` sehingga teks kontras di atas emas.
- **Hero blog** — `blog.php` memanggil page-hero tanpa variabel sehingga filter
  kategori tertutup nav fixed; kini hero breadcrumb+judul tampil.
- **Chip logo** — padding crop 8% menyeret separuh atas wordmark ke gambar;
  dikoreksi ke 1,5% agar chip hanya monogram.
- **Brosur 2 halaman** — Chrome memakai kertas A4 default; kini `@page size`
  per brosur menghasilkan tepat 1 halaman.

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
