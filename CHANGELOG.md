# Changelog — Website PT. Naharani Mandala Niaga

## v3.1.2 — Audit Edit Manual: Pengaman Dikembalikan + Breadcrumb Diperbaiki
Tanggal: 1 Desember 2026

### Latar belakang
Pemilik mengedit `pages/tim.page.php` secara manual dengan validasi data yang
lebih aman (is_array/is_scalar, cek foto, onerror monogram) — semuanya bagus
dan dipertahankan penuh di versi ini. Audit menemukan dua hal yang justru
berisiko mengembalikan gejala halaman mati.

### Diperbaiki
- **Pengaman `asset_file()` dikembalikan** (`function_exists` guard): versi
  edit manual memanggil `asset_file()` langsung — bila `functions.php` server
  masih versi lama (sebelum v3.0.6), halaman /tim/ Fatal Error lagi. Kini
  definisi lokal setara otomatis dipakai bila helper belum ada.
- **Breadcrumb dua tingkat yang benar**: `includes/page-hero.php` menandai
  crumb TERAKHIR sebagai posisi sekarang (bukan tautan). Crumbs lama hanya
  berisi "Beranda" → "Beranda" malah ditandai halaman aktif dan tidak bisa
  diklik. Kini: Beranda (tautan `/`) → Pimpinan & Manajemen (aktif).
- Guard `is_file()` untuk `content-tim.php` dan `bagan-organisasi.php`
  dikembalikan (hilang pada edit manual).

### Dipertahankan dari edit manual (tanpa perubahan perilaku)
- Validasi `is_array($p)`, `is_scalar($f)`, validasi mitra (url/label wajib).
- Cek `is_file()` per foto sebelum render `<img>`.
- onerror monogram: `const fallback=this.previousElementSibling; …`
- JSON-LD BreadcrumbList dengan domain tetap `https://nmncorporation.web.id`.

## v3.1.1 — Pengaman Versi: /tim/ Tidak Lagi Mati Bila functions.php Lama
Tanggal: 1 Desember 2026

### Akar masalah (laporan: "/tim/ tidak bisa kebuka setelah edit manual")
- `asset_file()` baru ditambahkan di **v3.0.6** (`includes/functions.php`).
  Server yang masih menjalankan functions.php versi lama tidak punya fungsi
  itu; `pages/tim.page.php` v3.1.0 memanggilnya → **Fatal error: Call to
  undefined function asset_file()** → halaman /tim/ mati total.
- Perilaku `asset()` juga berubah di v3.0.5 (path selalu root-relative),
  jadi `includes/functions.php` wajib ikut di-upload bersama tim.page.php.

### Ditambahkan
- **Pengaman versi di `pages/tim.page.php`**: bila `asset_file()` belum ada
  di server, disediakan definisi lokal setara (`function_exists` guard) —
  halaman tidak mati; foto tetap berusaha tampil, fallback monogram aktif.
- Guard `is_file()` untuk `includes/content-tim.php` dan
  `includes/bagan-organisasi.php`: bila file tak ada, halaman tetap jalan
  (degradasi anggun), bukan fatal error.

### Catatan Deploy
- `includes/functions.php` terbaru wajib di-upload bersama
  `pages/tim.page.php` agar foto tampil penuh (bukan hanya monogram) di
  /tim/ serta di halaman sub-folder lain.

## v3.1.0 — Kartu Pimpinan Kembali Berfoto Penuh (Keputusan Final Pemilik)
Tanggal: 1 Desember 2026

### Diubah
- **Blok kartu pimpinan dikembalikan ke `/tim/` dengan foto asli langsung tampil**
  (pemilik membatalkan keputusan v3.0.9 menghapus dan memilih perbaikan langsung):
  kelima pimpinan kini berfoto dari `assets/img/tim/` — foto yang sama dengan
  Bagan Struktur Organisasi ISO 9001:2015.
  - `nani.jpg` — Mrs. Nani Yuningsih (Komisaris)
  - `na.jpg` — Ms. Na Hari Andazani (Direktur Utama)
  - `ramayandi.jpg` — Mr. Ramayandi (Manager Operasional)
  - `yadi.jpg` — Mr. Yadi Edi Sunandar (Manager Keuangan & Admin)
  - `gugun.jpg` — Gugun Gunara (Senior Konsultan, kartu ber-border emas)
- `pages/tim.page.php` — kembali `require includes/content-tim.php`; kartu
  memakai markup foto v3.0.8: `<img class="person-card__foto">` + fallback
  monogram inisial emas via `onerror` bila gambar gagal dimuat. Tidak ada lagi
  slot "Foto menyusul" maupun ikon kamera di halaman mana pun.
- Header seksi baru "Struktur Pimpinan — Lima Orang di Balik Setiap Pesanan"
  di atas grid kartu, menyatu dengan gaya seksi lain.
- Urutan halaman: hero → kartu pimpinan berfoto → bagan organisasi ISO 9001:2015
  → empat unit kompetensi → CTA.
- Backlink Jaringan Konsultan (Top Konsultan, Pusat Perizinan, Digiman) tetap ada
  di kartu Gugun, blok Dukungan Perizinan beranda, dan footer.

### Catatan Deploy
- Push memicu deploy FTPS otomatis. Bila /tim/ masih memuat halaman lama di
  browser, gunakan jendela incognito atau hard-refresh (Ctrl+Shift+R) — shield
  DNSCloud juga bisa menyimpan salinan lama; purge cache edge bila perlu.

## v3.0.9 — Kartu Pimpinan Dihapus dari /tim/: Bagan Organisasi Jadi Satu Pintu
Tanggal: 1 Desember 2026

### Diubah
- **Blok kartu pimpinan ("Struktur pimpinan") dihapus seluruhnya dari `/tim/`**
  (permintaan pemilik, mengakhiri permasalahan slot foto yang menyita waktu):
  identitas pimpinan kini ditampilkan satu pintu oleh **Bagan Struktur Organisasi
  ISO 9001:2015** yang berada langsung di bawah hero — berfoto lengkap untuk
  kelima pimpinan (Komisaris, Direktur Utama, Penasehat Strategis, dua Manager),
  plus hirarki divisi dan QMR. Halaman kini: hero → bagan organisasi → empat unit
  kompetensi → CTA.
- `pages/tim.page.php` — `require includes/content-tim.php` dibuang (tak terpakai);
  docblock diperbarui. `includes/content-tim.php` tetap di repo sebagai data
  referensi (tidak dirujuk halaman mana pun, tanpa dampak runtime).
- Backlink Jaringan Konsultan (Top Konsultan, Pusat Perizinan, Digiman) tidak
  hilang dari situs: tetap tampil di blok Dukungan Perizinan beranda
  (`index.php` 304–306) dan footer (`includes/config.php`).
- CSS person-card/monogram v3.0.8 dibiarkan (kelas tak lagi dipakai di /tim/,
  tanpa efek ke halaman lain; pembersihan menyusul bila dikehendaki).

### Catatan Deploy
- Push memicu deploy FTPS otomatis. Bila /tim/ masih memuat halaman lama di
  browser, gunakan jendela incognito atau hard-refresh (Ctrl+Shift+R) — shield
  DNSCloud juga bisa menyimpan salinan lama; purge cache edge bila perlu.


## v3.0.8 — "Foto Menyusul" Dimusnahkan: Foto Tampil Penuh + Monogram Inisial
Tanggal: 1 Desember 2026

### Diubah
- **Halaman `/tim/` — teks "Foto menyusul" dihapus dari sistem** (permintaan pemilik):
  seluruh kartu pimpinan kini menampilkan foto dari `assets/img/tim/` — kelima berkas
  sudah terverifikasi identik dengan repo sejak diagnostik FTP v3.0.7c. Bila suatu saat
  foto gagal dimuat di browser (jaringan/edge) atau key `foto` kosong, kartu menampilkan
  **monogram inisial emas** (84×84, radius 18 — footprint identik dengan `.person-card__foto`,
  bahasa visual sama dengan avatar testimoni `.tst__ava`) — bukan lagi slot dashed
  "foto menyusul". `<img>` kini memakai `onerror` inline: gambar rusak otomatis
  digantikan monogram tanpa JS eksternal (situs tidak memakai CSP).
- **Bagan organisasi** — kelima `org__ava` diberi `onerror="this.remove()"`: bila foto
  gagal dimuat, simpul tetap utuh (jabatan + nama), tanpa ikon gambar rusak.
- **CSS** — `.person-card__ava` dinaikkan ke 84×84 radius 18 (sinkron dengan foto) dan
  varian `.person-card__ava--empty` (slot dashed v2.1) dihapus total beserta komentar
  usang "foto menyusul".

### Dihapus
- **Blok diagnostik runtime `NMN-DIAG` (v3.0.7d)** dari `pages/tim.page.php` — instrumen
  sementara "hapus setelah kasus foto tuntas"; kasus foto kini resmi tuntas: berkas,
  jalur, izin (644), dan isi (MD5) kelima foto di server terverifikasi benar (v3.0.7c),
  penyebab tampilan lama hanyalah cache OPcache/edge yang telah diatasi `.user.ini`
  (`opcache.validate_timestamps=1, revalidate_freq=0`) dan `Cache-Control: no-store`
  untuk HTML (v3.0.7c/d).

### Catatan Deploy
- Push ini memicu deploy FTPS otomatis (Metode 1). Setelah workflow selesai (±1–2 menit),
  buka `/tim/` dengan hard-refresh (Ctrl+Shift+R) — kelima foto tampil penuh, teks
  "Foto menyusul" tidak ada lagi di mana pun; view-source tidak lagi memuat komentar
  `NMN-DIAG`.

## v3.0.7 — Audit Menyeluruh: Tautan Footer Diperbaiki & Deploy cPanel Disinkronkan
Tanggal: 30 November 2026

### Diperbaiki
- **Tautan "Portal Klien" di footer 404 dari semua subhalaman** — `href="portal.php"`
  memakai jalur relatif, sehingga dari `/tim/`, `/blog/`, `/portofolio/`, `/studi-kasus/`,
  atau `/artikel/<slug>/` resolve ke `/tim/portal.php` dst. → 404. Kini root-relative
  (`/portal.php`) — kelas bug yang sama dengan yang diperbaiki v3.0.5 untuk aset.
  Ditemukan lewat audit referensi jalur otomatis atas 50 berkas PHP.
- **`.cpanel.yml` usang — risiko situs setengah ter-update** — daftar salinannya masih
  prasarana v3.0.3: tidak memasukkan `pages/`, `tim/`, `blog/`, `artikel/`, `portofolio/`,
  `studi-kasus/`, klaster admin & portal, `sitemap.xml`/`robots.txt` (yang justru WAJIB
  karena mod_rewrite mati di hosting), dan `scripts/`. Kini daftar salinan lengkap —
  Metode 2 (cPanel Git) aman dipakai.

### Diaudit — bersih (tidak diubah)
- 50 berkas PHP diaudit dengan skrip referensi jalur: require/include statis,
  `asset()`/`asset_file()`, key data foto/brosur/unduhan, href/src — selain dua temuan
  di atas, tidak ada jalur rusak.
- Redirect & form pada klaster portal/admin saling-relatif, tetapi semuanya memang
  dilayani di root (`.php` langsung) — konsisten dan aman.
- Guard `?lanjut=` di `portal.php` & `admin.php` sudah restriktif (hanya awalan halaman
  dashboard masing-masing) — tidak ada celah open-redirect.
- Kelima foto tim terpasang dan tampil (v3.0.6); tanggal artikel di `sitemap.xml` statis
  sinkron dengan `content-blog.php`.
- Tidak ada file duplikat yang dihapus: shim 301 di root (`tim.php` dll.), pasangan
  statis/dinamis `sitemap`/`robots`, dan seluruh `assets/readme/` adalah bagian disengaja
  dari arsitektur v3.0.4 (semua terdokumentasi & terreferensi).

### Catatan Deploy
- Deploy FTPS (Metode 1) masih gagal di `getaddrinfo ENOTFOUND` — nilai secret
  `FTP_SERVER` belum benar. Isi `nmncorporation.web.id` (tanpa `ftp://`, tanpa `ftp.`),
  simpan, lalu re-run workflow di tab Actions.
- **v3.0.7b** (setelah deploy sukses): exclude `deploy.yml` diperbaiki — pola lama
  `**/.git*` tidak mencakup isi folder, sehingga `.git/` (2,2 MB) dan `.github/`
  ikut ter-upload ke `public_html`. Kini `.git`, `.github`, `docs/`, dan dokumen repo
  di-exclude eksplisit. Catatan: berkas yang sudah ter-upload sebelumnya tidak dihapus
  otomatis oleh action — hapus folder `.git` dan `.github` di `public_html` sekali saja
  lewat cPanel File Manager (akses web ke sana sudah diblokir `.htaccess`).
- Riwayat deploy: run 19 (02:45) — sync lengkap pertama, semua kode v3.0.6b naik ke
  server; run 20 (10:08) — v3.0.7 (footer & README/worklog) naik; foto tim terverifikasi
  di server dengan konten identik repo. Deploy otomatis GitHub → cPanel resmi berfungsi.
- **v3.0.7c** — laporan "Foto menyusul masih tampil" diselidiki dengan diagnostik FTP
  langsung ke server (workflow sementara, kini sudah dihapus): MD5 `pages/tim.page.php`,
  `includes/functions.php`, `includes/content-tim.php`, dan kelima foto di server
  **identik dengan repo** — kode perbaikan benar di disk, izin 644, docroot benar.
  Kesimpulan: berkas benar tetapi PHP/edge masih menyajikan output lama. Dipasang
  `.user.ini` (`opcache.validate_timestamps=1`, `opcache.revalidate_freq=0`) yang
  dibaca ulang PHP-FPM otomatis ±5 menit tanpa restart, plus `Cache-Control:
  no-store` untuk HTML di `.htaccess` agar proxy/edge tidak menyimpan halaman lama.
- **v3.0.7d** — laporan masih "Foto menyusul" (screenshot 17:35 WIB — hanya 4 menit
  setelah `.user.ini` naik, kemungkinan besar belum terbaca FPM). Dipasang instrumen
  diagnostik runtime: komentar HTML `NMN-DIAG` di `pages/tim.page.php` mencetak
  kondisi nyata saat halaman dieksekusi — versi PHP, docroot, `open_basedir`, status
  OPcache, dan hasil `is_file()` tiap foto. Interpretasi: komentar TIDAK muncul di
  view-source → halaman tersaji dari cache/OPcache lama; muncul dengan
  `is_file=TIDAK` → jalur berkas tertampilkan langsung. Blok ini **sementara** dan
  dihapus setelah kasus tuntas. `.htaccess` juga kini mengirim `php_flag opcache`
  (jangkauan mod_php/LiteSpeed) sebagai pendamping `.user.ini` (PHP-FPM).

## v3.0.6 — Helper `asset_file()`: Foto Tim & Chip Brosur Benar-Benar Tampil
Tanggal: 30 November 2026

### Diperbaiki
- **Foto tim tetap "Foto menyusul" di `/tim/` meski kelima foto sudah ada di repo** —
  sejak v3.0.5b path foto di `content-tim.php` root-relative (`/assets/img/tim/nani.jpg`),
  tetapi cek `is_file(__DIR__ . '/' . $foto)` di `pages/tim.page.php` mengecek
  `pages/assets/img/tim/…` yang tidak ada → placeholder yang selalu tampil.
  Kini cek memakai helper baru `asset_file()` (`includes/functions.php`) yang selalu
  me-resolve path aset terhadap **root proyek**, apa pun folder file pemanggil.
- Pola cek yang sama diterapkan juga pada cek brosur/unduhan (pola bug identik):
  `pages/portofolio.page.php` (chip brosur di CTA tak muncul), `index.php`
  (tombol Brosur PDF kartu layanan + kartu Starter Kit unduhan).

### Ditambahkan
- `asset_file(string $path): string` di `includes/functions.php` — pasangan
  `asset()` untuk kebutuhan cek keberadaan file di sisi server.
- `assets/img/tim/README.txt` diperbarui: lima slot foto terisi, cara mengganti foto.

### Catatan Deploy (penting)
- Semua run workflow "Deploy ke cPanel" (FTPS) gagal sejak v3.0.1 dengan error
  `Input required and not supplied: server` — secret `FTP_SERVER`, `FTP_USERNAME`,
  dan `FTP_PASSWORD` belum diisi di GitHub (Settings → Secrets and variables →
  Actions). Selama secrets kosong, push ke GitHub TIDAK otomatis mengubah situs
  live; isi ketiganya lalu jalankan ulang workflow di tab Actions.
- Riwayat deploy v3.0.6: **run 17** (pemicu push) gagal — secret belum lengkap;
  **run 18** (dispatch manual) gagal `getaddrinfo ENOTFOUND` — nilai `FTP_SERVER`
  tidak bisa di-resolve DNS. Penyebab umum: subdomain `ftp.` yang tidak dibuat,
  awalan `ftp://`, atau typo. Gunakan domain yang benar-benar resolve (mis.
  `nmncorporation.web.id`) atau alamat persis dari cPanel → FTP Accounts →
  Configure FTP Client, simpan ulang secret, lalu re-run workflow.
- README disinkronkan: badge versi 3.0.5 → 3.0.6 dan baris status foto tim
  diperbarui (kelima pimpinan berfoto lengkap, tanpa placeholder).

## v3.0.5 — Foto Tim Pulih + Bagan Organisasi di Beranda
Tanggal: 29 November 2026

### Diperbaiki
- **Foto tim hilang di `/tim/`** — akar masalah: `asset('assets/img/tim/…')` tanpa leading slash;
  di `/tim.php` (root) resolusinya benar, tetapi sejak URL bersih `/tim/` browser meminta
  `/tim/assets/img/tim/…` → 404. `asset()` kini **selalu root-relative** (`/assets/…`) — sekali
  perbaikan untuk semua aset (foto tim, brosur PDF, unduhan) di kedalaman folder mana pun.

### Ditambahkan
- **Bagan Struktur Organisasi ISO 9001:2015 kini tampil di beranda** (`/#struktur-organisasi`,
  setelah Ruang Lingkup KBLI) — markup diekstrak ke `includes/bagan-organisasi.php` dan dipakai
  bersama halaman Tim (sumber tunggal, tanpa duplikasi).
- Footer: link "Struktur Organisasi"; sitemap (XML statis + PHP dinamis) mendapat anchor baru.

### Diverifikasi
- Lint bersih; 5 foto `/assets/img/tim/*.jpg` → 200 via halaman `/tim/`; bagan muncul di `/` dan
  `/tim/` dari satu include; semua halaman utama tetap 200 tanpa warning.

## v3.0.4 — URL Bersih Tanpa .php (Alamat Profesional)
Tanggal: 29 November 2026

### Latar
Alamat lama seperti `nmncorporation.web.id/index.php#beranda`, `/tim.php`, atau
`artikel.php?slug=...` terasa "situs abal-abal". Dibersihkan total menjadi alamat kelas dunia.

### Kendala yang ditangani
`mod_rewrite` **terbukti mati** di hosting (temuan v3.0.2) — RewriteRule tidak bisa dipakai.
Solusi: **direktori fisik + shim 301**, bekerja di Apache apa pun tanpa mod_rewrite.

### Ditambahkan
- **Alamat bersih**: `/`, `/studi-kasus/`, `/portofolio/`, `/tim/`, `/blog/`, `/blog/?kat=…`,
  `/artikel/<slug>/` untuk 4 artikel — setiap folder memuat `index.php` shim yang memanggil
  konten asli di `pages/*.page.php` (sumber tunggal, `dirname(__DIR__)` untuk includes).
- **Redirect 301 semua URL lama**: `tim.php` → `/tim/`, `blog.php` (+query `?kat`) → `/blog/`,
  `studi-kasus.php` → `/studi-kasus/`, `portofolio.php` → `/portofolio/`,
  `artikel.php?slug=X` → `/artikel/X/` (slug tak dikenal → `/blog/`),
  `/index.php` → `/` (guard di index.php — persis alamat yang dikeluhkan).
- **og:image root-absolute** (`/assets/img/og-image.jpg`) — benar di semua kedalaman folder;
  canonical otomatis mengikuti alamat bersih via `REQUEST_URI`.
- Semua link internal di-root-relative: nav (`/#layanan`, `/blog/`, `/tim/`, …), footer,
  logo (`/`), skip-link, CTA (`/#kontak`), breadcrumb, kartu blog, prev/next/terkait artikel,
  JSON-LD `@id`, 404, chip filter kategori (`/blog/?kat=…`), teaser index.
- `sitemap.xml` statis & `sitemap.php` dinamis sinkron dengan alamat bersih.
- Dokumen (README, TUTORIAL-LENGKAP, PANDUAN-DEPLOY) disinkronkan: pohon berkas baru
  (`pages/`, folder halaman, shim per artikel), instruksi tambah artikel kini menyertakan
  pembuatan shim `artikel/<slug>/index.php`.

### Dipertahankan
- Portal klien & panel admin memakai alamat `.php` sebagaimana lazimnya aplikasi internal.
- Semua URL lama tetap hidup via 301 — bookmark & peringkat SEO tidak hilang.

### Diverifikasi
- Lint seluruh PHP bersih; 13 uji URL: 7 halaman bersih 200 tanpa warning, 6 redirect 301
  tepat sasaran (termasuk `/index.php#beranda` → `/` dan `?kat` terbawa); canonical & og:image
  benar di `/tim/` dan `/artikel/<slug>/`; tidak tersisa link `.php` di file publik.

## v3.0.3 — Bagan Struktur Organisasi ISO 9001:2015 + Foto Gugun Gunara
Tanggal: 29 November 2026

### Ditambahkan
- **Bagan struktur organisasi kelas premium** di `tim.php` — selaras ISO 9001:2015, murni CSS tanpa JS:
  - Tingkat pengawasan: **Komisaris** (dashed) & **Penasehat Strategis — Senior Konsultan** (dashed) menyambung ke
  - **Direktur Utama** (Pimpinan Puncak — Pasal 5.1) → T-bar ke **Manager Operasional** & **Manager Keuangan & Admin** (Pasal 5.3) → 6 divisi pelaksana **tanpa nama pribadi** (Pengadaan & Perdagangan, Konveksi & Merchandise, Logistik & Angkutan, Rental Armada, Keuangan & Penagihan, Administrasi & Dokumentasi) + **Perwakilan Manajemen Mutu/QMR** lintas divisi (Pasal 9.2 & 10).
  - Pita ISO: badge `ISO 9001:2015`, peta pasal 5–10, chip siklus **PDCA**; legenda garis komando vs pengawasan/penasehat.
  - Konektor presisi murni CSS (kolom tanpa gap → pusat sel tepat di 1/6·3/6·5/6); kartu divisi tinggi seragam; runtuh rapi jadi tumpukan ber-rel emas di layar ≤720px; hormati `prefers-reduced-motion`.
- **Foto Gugun Gunara** (`assets/img/tim/gugun.jpg`, persegi 480×480 dari foto profil GConsultant yang diunggul pemilik) — kartu konsultan kini memakai foto sungguhan (sebelumnya placeholder "Foto menyusul").

### Dipertahankan (sesuai permintaan)
- Nama pimpinan yang sudah fix tetap jalan: Nani Yuningsih, Na Hari Andazani, Ramayandi, Yadi Edi Sunandar, Gugun Gunara; posisi lain memakai jabatan/bagian saja.

### Diverifikasi
- Lint 34 file PHP bersih; 9 halaman smoke-test 200 tanpa warning; bagan 12 simpul + 6 divisi + foto terpasang; screenshot bukti visual desktop (1440px) & mobile (390px) di `download/bukti-visual/tim-bagan-*.png`.

## v3.0.2 — Perbaikan Situs Live: Tahan-Tanpa-mbstring + .htaccess Full Power + SEO Statis
Tanggal: 29 November 2026

### Diagnosis produksi (nmncorporation.web.id)
- Gejala: beranda "loading terus, isi tak terlihat" (preloader macet) + blog/artikel 500.
- Bukti: HTML live terpotong di byte 36.863 — TEPAT sebelum hasil `mb_strtolower()` pada kartu KBLI pertama (`index.php:277`); render lokal penuh = 69.317 byte. `clean_text()` (berisi `mb_substr`) dipanggil sebelum output di `blog.php:17` & `artikel.php:12` → 500/0 byte. Halaman tanpa `mb_*` (tim, studi-kasus, portofolio) utuh semua.
- **Akar: ekstensi `mbstring` tidak aktif di hosting** → PHP fatal di tengah render → footer + `<script>` tak terkirim → preloader tak pernah ditutup.
- Temuan tambahan: `mod_rewrite`/AllowOverride mati di server (robots.txt & sitemap.xml 404, `index.php` tak di-redirect 301, header keamanan tak terpasang).

### Ditambahkan
- **Polyfill mbstring** di `includes/functions.php` (v3.0.2): `mb_strtolower` & `mb_substr` didefinisikan otomatis bila ekstensi mati (teks Indonesia aman-ASCII) — situs kini TIDAK PERNAH mati gara-gara mbstring; begitu ekstensi diaktifkan, fungsi asli Unicode yang dipakai.
- **`.htaccess` full power**: semua blok dibungkus `<IfModule>` (anti-500); `AddDefaultCharset`; deny `storage/`, `includes/`, `scripts/`, `.git` via `Redirect 403` (jalan tanpa mod_rewrite); FilesMatch diperluas (zip/sql/env/lock/sh) dengan `robots.txt` sengaja dikecualikan agar tetap publik; fallback authz untuk Apache lama; kondisi `!-f` sehingga berkas statis menang atas rewrite.
- **`robots.txt` & `sitemap.xml` statis** (16 URL, domain produksi) — SEO tetap jalan walau mod_rewrite mati; jika rewrite hidup, versi dinamis otomatis menang.

## v3.0.1 — README Sinematik + Tutorial Hulu-ke-Hilir untuk Orang Awam
Tanggal: 29 November 2026

### Ditambahkan
- **README.md v2 (sinematik)**: banner & palet warna **SVG animasi** (SMIL — hidup saat README dibuka di GitHub), tangkapan layar desktop & ponsel, tabel kontras WCAG hasil perhitungan kode (16.8:1 AAA … 5.0:1 AA), tabel sistem animasi lengkap teknik + fallback, cuplikan kode PHP 8.5, pohon struktur proyek ter-annotation, dan **bab tutorial 10 tahap dari nol sampai online** yang bisa diikuti orang awam — glosarium istilah, 3 metode upload (cPanel/FileZilla/Git), aktifasi PHP 8.5, peta edit konten berkas-per-berkas, penjelasan "database" hulu-ke-hilir dengan diagram Mermaid, aktifasi portal & admin, SSL/HTTPS, uji 12 poin, checklist go-live, troubleshooting 13 gejala, FAQ deploy, dan auto-deploy ala Vercel.
- `docs/TUTORIAL-LENGKAP.md` — versi mandiri bab tutorial (siap cetak/bagikan).
- `assets/readme/` — banner.svg, palette.svg, divider.svg, footer.svg (animasi SMIL) + 3 tangkapan layar terkompresi.
- Aset auto-deploy (`deploy/`, `.github/workflows/deploy.yml`) kini ikut tersalin ke paket distribusi.

## v3.0.0 — Full Animation Ringan, Palet Ter-Audit WCAG, PHP 8.5
Tanggal: 29 November 2026

### Ditambahkan
- **Koreografi hero murni CSS**: judul per baris dengan mask reveal (`.tline`), stagger masuk untuk eyebrow → judul → lead → CTA → trust badge, orbit visual dengan zoom lembut — berjalan tanpa JavaScript, degradasi aman bila animasi tidak didukung.
- **Border conic berputar** pada kartu saat hover via `@property --spin` + mask composite (hanya perangkat ber-hover; ponsel tidak dibebani).
- **Spotlight kursor** pada kartu: JS hanya mengisi `--mx/--my`, gradien dihitung CSS.
- **Tombol magnetik** pada CTA emas: tarikan halus via `--mag-x/--mag-y`, tetap GPU-friendly (transform).
- **Garis timeline "tumbuh"** mengikuti gulir dengan CSS scroll-driven animation (`animation-timeline: view()`), statis pada browser lama.
- **FAQ buka-tutup halus** dengan `interpolate-size: allow-keywords` + `::details-content` (height auto), instan pada browser lama.
- **Transisi antarhalaman** via `@view-transition { navigation: auto; }` (Chrome/Edge 126+; no-op di lainnya).
- **Hemat energi**: semua animasi CSS berhenti saat tab tersembunyi (`html.is-hidden`); canvas partikel berhenti saat hero keluar viewport (IntersectionObserver); preloader keluar dengan geseran halus; ticker berhenti saat di-hover.
- `content-visibility: auto` + `contain-intrinsic-size` untuk seksi di bawah lipatan yang bukan target anchor (#keunggulan, #legalitas, #testimoni, #unduhan).
- Fokus keyboard jelas (`:focus-visible` gold), scrollbar serasi tema, `scroll-margin-top` anti-tertutup nav, angka statistik tabular.
- Stagger reveal pada kartu blog & judul/lead page-hero (crumbs + judul + lead).

### Diperbarui
- **Palet warna ter-audit WCAG** (dihitung, bukan ditaksir): disiplin 2 keluarga hue — emas 37–42° untuk interaksi/brand, navy/sky 213–222° untuk info sekunder; hijau/merah hanya semantik status.
  - `--muted` dinaikkan `#9AA7C2` → `#A9B4CF` (kontras di panel navy 5.9, sebelumnya 4.5-marginal); token baru `--faint`, `--sky`, `--sky-2`, `--ok`, `--ok-deep`, `--err`.
  - **Perbaikan kontras**: teks putih pada tombol WhatsApp `#22C15E` (2.37 — GAGAL) → `--ok-deep #148043` (5.0, AA).
- Performa latar: `filter: blur(30px)` aurora dihapus (radial gradient sudah lembut); `backdrop-filter` dihapus dari orbit core; animasi layer besar diperlambat 2× di layar ≤768px.
- `meta name="color-scheme" content="dark"`; `fetchpriority="high"` pada logo hero.

### Diubah ke PHP 8.5
- **Guard versi ramah** di `includes/functions.php` (sintaks 8.0): di PHP < 8.5 situs menampilkan pesan instruksi upgrade, bukan white-screen parse error.
- **`includes/php85.php` (baru)**: satu-satunya berkas ber-sintaks 8.5, mudah diaudit —
  - pipe operator `|>` pada `clean_text()`, `tgl_id()`, `minute_baca()`;
  - `array_first()` bawaan dipakai templat (FAQ pertama di beranda);
  - atribut `#[\NoDiscard]` pada `csrf_check()`, `rate_limit_ok()`, `store_message()` — PHP memperingatkan bila nilai baliknya diabaikan.
- Dokumen deploy diperbarui ke PHP 8.5 (PANDUAN-DEPLOY.txt, README.md).

### Performa (perkiraan)
- Filter blur area penuh layar + backdrop-filter area besar dihilangkan → berkurang bekan paint/GPU paling berat di ponsel kelas bawah.
- Animasi melebihi kebutuhan dihentikan: tab tersembunyi, hero tak terlihat, perangkat sentuh, `prefers-reduced-motion`.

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
