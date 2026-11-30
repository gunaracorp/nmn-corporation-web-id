<div align="center">

<img src="assets/readme/banner.svg" alt="NMN Corporation — Website Korporat Full Animation PHP 8.5" width="100%"/>

<img src="https://readme-typing-svg.demolab.com?font=Space+Grotesk&weight=600&size=22&pause=1100&color=F2D48F&center=true&vCenter=true&width=920&height=44&lines=Full+animation+tapi+ringan+di+ponsel+kelas+bawah;Palet+ter-audit+WCAG+—+nol+warna+berbenturan;PHP+8.5+%7C+Pipe+operator+%7C+Zero+database;Upload+ke+shared+hosting+lengkap+dalam+5+menit;Panduan+hulu-ke-hilir+bisa+diikuti+orang+awam" alt="Animasi teks: nilai jual website NMN" />

<br/>

![PHP 8.5](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Versi](https://img.shields.io/badge/versi-3.0.6-d8ad55?style=for-the-badge&logo=semver&logoColor=white)
![WCAG](https://img.shields.io/badge/WCAG_2.1-AA_%2F_AAA-148043?style=for-the-badge&logo=webcomponentsdotorg&logoColor=white)
![Database](https://img.shields.io/badge/database-ZERO-27447C?style=for-the-badge&logo=databricks&logoColor=white)
![Shared hosting](https://img.shields.io/badge/shared_hosting-SIAP-8fb7e8?style=for-the-badge&logo=cpanel&logoColor=white)
![Deploy](https://img.shields.io/github/actions/workflow/status/gunaracorp/nmn-corporation-web-id/deploy.yml?style=for-the-badge&label=auto-deploy)
![Stars](https://img.shields.io/github/stars/gunaracorp/nmn-corporation-web-id?style=for-the-badge&color=d8ad55)

**[🖼️ Preview](#preview)** · **[🚀 Instalasi](#instalasi-cepat)** · **[📚 Tutorial Lengkap](#tutorial)** · **[✏️ Apa yang Diedit](#yang-diedit)** · **[🗄️ "Database"](#database)** · **[🧯 Troubleshooting](#troubleshooting)** · **[🗺️ Roadmap](#roadmap)**

</div>

<img src="assets/readme/divider.svg" alt="" width="100%"/>

<a id="tentang"></a>
## ✨ Tentang Website Ini

Website korporat resmi **PT. Naharani Mandala Niaga (NMN)** — perusahaan perdagangan besar, konveksi & tekstil, serta jasa angkutan barang dan rental kendaraan yang bermarkas di **Botanica, Jl. Dr Djunjunan No. 143-149, GF-C08, Pajajaran, Cicendo, Kota Bandung, Jawa Barat 40161**. Website ini mencakup **9 kode KBLI resmi** (dari Surat Pernyataan Pendirian) dan dirancang untuk melayani pengadaan perusahaan, instansi pemerintah, BUMN/BUMD, swasta, hingga UMKM di seluruh Indonesia.

Yang membuatnya berbeda dari website korporat umumnya: **ini bukan template.** Seluruh desain, sistem animasi, palet warna, dan arsitektur PHP-nya dibangun khusus dari nol dengan tiga janji yang semuanya terukur:

1. **Full animation tapi ringan** — koreografi masuk, border conic berputar, spotlight kursor, tombol magnetik, garis timeline yang tumbuh mengikuti gulir, transisi antarhalaman — sementara ukuran totalnya tetap **1 berkas CSS (± 71 KB) + 1 berkas JS (± 15 KB)**, tanpa framework, tanpa jQuery, tanpa library animasi pihak ketiga. Semua animasi berjalan lewat `transform`/`opacity` yang dipercepat GPU, dan otomatis **berhenti** saat tab tersembunyi, saat hero tak terlihat, di perangkat sentuh, atau saat pengguna meminta `prefers-reduced-motion`.
2. **Warna jelas, tidak ada yang berbenturan** — disiplin **dua keluarga hue saja**: emas 37–42° untuk brand/interaksi dan navy/sky 213–222° untuk latar/info, ditambah hijau–merah yang hanya boleh muncul sebagai semantik status. Semua rasio kontras **dihitung dengan kode** (bukan ditaksir) — teks utama mencapai **AAA (16.8 : 1)** dan pasangan terendah pun tetap lolos **AA (5.0 : 1)**.
3. **PHP 8.5 sungguhan, bukan sekadar angka di badge** — sintaks khusus 8.5 (pipe operator `|>`, `array_first()`/`array_last()`, atribut `#[\NoDiscard]`) dipakai langsung, terpusat rapi di satu berkas `includes/php85.php` agar mudah diaudit. Di PHP lebih lama dari 8.5, situs menampilkan **pesan instruksi upgrade yang ramah** — bukan layar putih parse error.

<div align="center">
<table>
<tr><th align="center">📊 Angka Kunci</th><th align="center">Nilai</th><th align="center">📊 Angka Kunci</th><th align="center">Nilai</th></tr>
<tr><td>🧱 Total berkas proyek</td><td align="center"><b>67 berkas</b></td><td>🐘 PHP minimum</td><td align="center"><b>8.5</b> (rilis 20 Nov 2025)</td></tr>
<tr><td>🎨 CSS (seluruh desain + animasi)</td><td align="center"><b>± 71 KB</b> — 1 berkas</td><td>🗄️ Database (MySQL dll.)</td><td align="center"><b>Tidak perlu</b> — 0 konfigurasi</td></tr>
<tr><td>⚡ JavaScript (seluruh interaksi)</td><td align="center"><b>± 15 KB</b> — 1 berkas</td><td>📐 Kode KBLI tercakup</td><td align="center"><b>9 kode</b> resmi</td></tr>
<tr><td>🔌 Library pihak ketiga (runtime)</td><td align="center"><b>0</b></td><td>🏢 Pilar bisnis di layanan</td><td align="center"><b>6 layanan</b> + 8 katalog</td></tr>
<tr><td>✅ Pasangan warna WCAG terendah</td><td align="center"><b>5.0 : 1 (AA)</b></td><td>📈 Kontras teks utama</td><td align="center"><b>16.8 : 1 (AAA)</b></td></tr>
<tr><td>⏱️ Target deploy di cPanel</td><td align="center"><b>± 5 menit</b></td><td>🔐 Proteksi form & portal</td><td align="center"><b>CSRF · honeypot · rate-limit · bcrypt</b></td></tr>
</table>
</div>

---

<a id="fitur"></a>
## 🚀 Fitur Lengkap

### 🎬 Sisi desain, animasi & pengalaman pengguna

| # | Fitur | Teknologi | Catatan |
|---|-------|-----------|---------|
| 1 | Koreografi hero: judul muncul **per baris** lewat mask reveal, eyebrow → judul → lead → CTA → trust badge masuk berurutan | CSS murni (`@keyframes` + stagger delay) | **Berjalan tanpa JavaScript** |
| 2 | Border conic **berputar** pada kartu saat hover | `@property --spin` + `mask composite` | Hanya perangkat ber-hover — ponsel tidak dibebani |
| 3 | **Spotlight kursor** mengikuti mouse di permukaan kartu | JS hanya mengisi `--mx/--my`, gradien dihitung CSS | Hemat: satu event listener, nol repaint besar |
| 4 | **Tombol magnetik** pada CTA emas | Variabel CSS `--mag-x/--mag-y` + `transform` | GPU-friendly, tidak menggeser layout |
| 5 | Garis timeline **tumbuh mengikuti gulir** | CSS scroll-driven animation (`animation-timeline: view()`) | Statis elegan di browser lama |
| 6 | FAQ buka-tutup **halus tinggi otomatis** | `interpolate-size: allow-keywords` + `::details-content` | Instan di browser lama — tetap berfungsi |
| 7 | **Transisi antarhalaman** lembut | `@view-transition { navigation: auto; }` | Chrome/Edge 126+, no-op aman di lainnya |
| 8 | Reveal-on-scroll + stagger kartu blog, counter statistik angka tabular, ticker istilah (berhenti saat di-hover), denyut cincin tombol WhatsApp, aurora, grid, orbit 3D, tilt kartu, partikel jaringan canvas | CSS + canvas vanilla | Semua menghormati `prefers-reduced-motion` |
| 9 | **Penghematan energi otomatis**: animasi berhenti saat tab tersembunyi (`html.is-hidden`), canvas partikel berhenti saat hero keluar viewport (IntersectionObserver), `filter: blur` & `backdrop-filter` mahal dihapus dari area besar, `content-visibility: auto` untuk seksi di bawah lipatan, layer besar diperlambat 2× di layar ≤ 768px | CSS + vanilla JS | Inilah rahasia "full animation tapi ringan" |
| 10 | Aksesibilitas: fokus keyboard emas jelas (`:focus-visible`), scrollbar serasi tema, `scroll-margin-top` anti tertutup navbar, `color-scheme: dark` | CSS | Bagian dari standar kelas dunia |

### 📄 Sisi konten & halaman

| Halaman / Berkas | Isi |
|------------------|-----|
| `index.php` | Beranda satu-halaman: 6 pilar layanan (masing-masing dengan brosur PDF), katalog 8 kategori, alur proses 5 tahap, keunggulan + statistik, ruang lingkup 9 KBLI, testimoni, FAQ, pusat unduhan (lead magnet), kontak |
| `/studi-kasus/` | Alur kerja terstruktur per jenis kebutuhan (situasi → alur → hasil) — ber-badge "Contoh Alur" sampai diganti data proyek nyata |
| `/portofolio/` | Galeri jenis keluaran + unduhan brosur PDF |
| `/tim/` | Struktur pimpinan & manajemen + bagan organisasi ISO 9001:2015 + 4 unit kompetensi |
| `/blog/` + `/artikel/<slug>/` | Blog edukasi dengan filter kategori, artikel terkait, estimasi waktu baca — **tanpa database**, cukup tambah satu elemen array + satu shim direktori |
| `portal.php` → `portal-dashboard.php` → `portal-dokumen.php` | **Portal klien**: login, lihat status permintaan (`PM-<tahun>-NNN`), riwayat perubahan, unggah/unduh dokumen, notifikasi email otomatis |
| `admin.php` → `admin-dashboard.php` → `admin-aksi.php` | **Panel admin internal**: kelola semua klien, perbarui tahap + catatan kerja, riwayat perubahan, log email |
| `404.php` | Halaman 404 futuristik khusus NMN |
| `sitemap.php` / `robots.php` | Dinamis — terakses sebagai `/sitemap.xml` dan `/robots.txt` tanpa berkas fisik |
| `assets/brosur/` | 4 brosur PDF vektor satu halaman per pilar bisnis (navy-gold) |
| `assets/unduh/` | Lead magnet: Checklist Pengadaan 12 Poin + Brosur Lengkap NMN |

### 🔍 SEO & keamanan (sudah "tersalt" di dalam kode)

- Meta deskripsi per halaman, Open Graph lengkap dengan og-image, JSON-LD **Organization + FAQPage + Service + Article + BreadcrumbList**
- `sitemap.xml` & `robots.txt` dinamis, URL bersih (`/index.php` → 301 ke `/`)
- Form kontak: **token CSRF, honeypot anti-bot, rate limit 5 pesan/jam/IP**, validasi + sanitasi menyeluruh, escaping semua output (anti-XSS)
- Portal: sesi terpisah klien vs admin, password **bcrypt**, proteksi upload, anti directory traversal, anti enumerasi akun — laporan audit 15 area ada di [`AUDIT-PORTAL.md`](AUDIT-PORTAL.md)
- Header keamanan (`nosniff`, `frame SAMEORIGIN`, `referrer-policy`), cookie `HttpOnly + SameSite`, directory listing dinonaktifkan, folder `storage/` **deny-all** dari publik
- Cache-busting aset otomatis: versi berubah sendiri saat berkas CSS/JS diedit

---

<a id="preview"></a>
## 🖼️ Tampilan Website

| Beranda — desktop | Blog edukasi — desktop |
|-------------------|------------------------|
| <img src="assets/readme/preview-beranda.png" alt="Tampilan beranda NMN Corporation di desktop: hero navy-emas dengan orbit visual" width="100%"/> | <img src="assets/readme/preview-blog.png" alt="Tampilan halaman blog edukasi NMN di desktop" width="100%"/> |

<div align="center">
<img src="assets/readme/preview-mobile.png" alt="Tampilan beranda NMN di ponsel" width="300"/><br/>
<sub>📱 Versi ponsel — animasi otomatis diperlambat & dihemat di layar kecil, layout turun satu kolom</sub>
</div>

---

<a id="design-system"></a>
## 🎨 Design System — Palet Ter-Audit, Nol Benturan

<div align="center">
<img src="assets/readme/palette.svg" alt="Palet warna NMN — dua keluarga hue ter-audit WCAG" width="100%"/>
</div>

Rahasia "warna jelas tidak ada yang berbenturan" bukan intuisi — melainkan **disiplin**. Aturan yang dipatuhi seluruh halaman:

1. **Dua keluarga hue saja.** Emas **37–42°** dilarang dipakai untuk latar besar; navy/sky **213–222°** dilarang dipakai sebagai warna aksi. Tidak ada hue ketiga (ungu, teal, oranye) yang menyusup.
2. **Hijau–merah hanya semantik.** Hijau hanya muncul untuk status sukses/tombol WhatsApp, merah hanya untuk galat — tidak pernah jadi dekorasi.
3. **Semua rasio kontras dihitung dengan kode.** Tabel di bawah adalah hasil perhitungan WCAG 2.1 (relative luminance), bukan perkiraan mata.

| Token | Hex | Peran | Ditempatkan di atas | Rasio | Status WCAG |
|-------|-----|-------|---------------------|------:|-------------|
| `--ink` | `#E9EDF6` | Teks utama | `--bg #060B18` | **16.8 : 1** | ✅ AAA |
| `--ink` | `#E9EDF6` | Teks utama | `--bg-2 #0A1428` | **15.7 : 1** | ✅ AAA |
| `--muted` | `#A9B4CF` | Teks sekunder | `--bg #060B18` | **9.5 : 1** | ✅ AAA |
| `--muted` | `#A9B4CF` | Teks sekunder | `--bg-3 #0E1C38` | **8.2 : 1** | ✅ AAA |
| `--muted` | `#A9B4CF` | Teks sekunder | `--navy #1E345D` | **5.9 : 1** | ✅ AA |
| `--gold-2` | `#F2D48F` | Teks emas terang | `--bg #060B18` | **13.7 : 1** | ✅ AAA |
| `--gold` | `#D8AD55` | Aksen emas utama | `--bg #060B18` | **9.4 : 1** | ✅ AAA |
| `--gold-3` | `#A97B2F` | Emas teks panel | `--bg #060B18` | **5.2 : 1** | ✅ AA |
| `--sky` | `#8FB7E8` | Aksen info sekunder | `--bg #060B18` | **9.5 : 1** | ✅ AAA |
| `--sky-2` | `#C6DBF7` | Teks info terang | `--bg-3 #0E1C38` | **12.0 : 1** | ✅ AAA |
| `--faint` | `#6F7D9C` | Metainfo kecil | `--bg #060B18` | **4.8 : 1** | ✅ AA |
| putih | `#FFFFFF` | Label tombol WhatsApp | `--ok-deep #148043` | **5.0 : 1** | ✅ AA |
| `--ok` | `#86EFAC` | Status sukses | `--bg #060B18` | **14.0 : 1** | ✅ AAA |
| `--err` | `#FFB3B3` | Status galat | `--bg #060B18` | **11.6 : 1** | ✅ AAA |

> 💡 Perbaikan paling penting di v3: tombol WhatsApp sebelumnya hijau `#22C15E` dengan teks putih berkontras **2.37 : 1 (GAGAL WCAG)** — kini diganti `#148043` dengan kontras **5.0 : 1 (AA)**. Teks sekunder juga dinaikkan dari `#9AA7C2` (4.5 — marginal) ke `#A9B4CF`.

**Tipografi:** judul memakai *Space Grotesk*, teks isi *Plus Jakarta Sans* — keduanya dengan fallback `'Segoe UI', sans-serif`, jadi tanpa Google Fonts pun website tetap tampil rapi. Jarak sudut konsisten memakai token `--radius: 18px` dan easing tunggal `cubic-bezier(.22, 1, .36, 1)` supaya seluruh gerakan website terasa satu tangan yang mendesain.

---

<a id="php85"></a>
## 🐘 PHP 8.5 — Versi Terbaru, Dipakai Sungguhan

PHP 8.5 dirilis resmi **20 November 2025** dan website ini memakai fitur-fiturnya langsung — bukan hanya kompatibel. Seluruh sintaks khusus 8.5 dikumpulkan di **satu berkas** `includes/php85.php` supaya mudah diaudit:

```php
// Pipe operator |> — rantai transformasi tanpa variabel sementara
function clean_text(?string $s, int $max = 2000): string
{
    return ($s ?? '')
        |> (fn($v) => str_replace(["\r", "\0"], '', $v))
        |> trim(...)
        |> (fn($v) => mb_substr($v, 0, $max));
}

// array_first() — baca ujung array tanpa reset() ganda (dipakai templat FAQ)
// Atribut #[\NoDiscard] — nilai balik WAJIB dipakai; PHP memperingatkan bila diabaikan
#[\NoDiscard]
function csrf_check(): bool { /* ... */ }
```

Dua lapis pengaman versi yang menyertainya:

| Situasi | Perilaku |
|---------|----------|
| Hosting sudah **PHP 8.5** | Semua fitur jalan penuh |
| Hosting masih **PHP < 8.5** | `includes/functions.php` (ber-sintaks 8.0) sempat berjalan dan menampilkan **pesan ramah berisi instruksi upgrade** — bukan white screen parse error |

Sintaks 8.0-versi di `functions.php` diperiksa *lebih dulu* sebelum `php85.php` dikompilasi — inilah alasan pengunjung PHP lama melihat arahan, bukan error.

---

<a id="struktur"></a>
## 📁 Struktur Proyek

```text
nmn-corporation-web-id/
├── index.php                    # Beranda satu-halaman (layanan, katalog, proses, KBLI, FAQ, kontak)
├── studi-kasus.php              # 301 → /studi-kasus/   (kompatibilitas URL lama)
├── portofolio.php               # 301 → /portofolio/
├── tim.php                      # 301 → /tim/
├── blog.php                     # 301 → /blog/ (+ query ?kat)
├── artikel.php                  # 301 → /artikel/<slug>/ (slug tak dikenal → /blog/)
├── blog/index.php               # Alamat bersih /blog/
├── tim/index.php                # Alamat bersih /tim/ (bagan ISO 9001:2015 ada di pages/tim.page.php)
├── studi-kasus/index.php        # Alamat bersih /studi-kasus/
├── portofolio/index.php         # Alamat bersih /portofolio/
├── artikel/<slug>/index.php     # Alamat bersih /artikel/<slug>/ — satu shim per artikel
├── pages/                       # Konten asli halaman (*.page.php) — edit konten di sini
├── portal.php                   # Login portal klien
├── portal-dashboard.php         # Dashboard klien (status, riwayat)
├── portal-dokumen.php           # Unggah/unduh dokumen klien
├── admin.php                    # Login admin internal
├── admin-dashboard.php          # Panel admin (kelola semua klien)
├── admin-aksi.php               # Handler aksi admin
├── proses-kontak.php            # Handler form kontak (CSRF + anti-spam + email)
├── proses-portal-upload.php     # Handler unggah dokumen klien
├── proses-portal-hapus.php      # Handler hapus dokumen klien
├── 404.php                      # Halaman 404 futuristik
├── sitemap.php                  # Diakses sebagai /sitemap.xml (dinamis)
├── robots.php                   # Diakses sebagai /robots.txt (dinamis)
├── .htaccess                    # Rewrite URL, cache GZIP, header keamanan, deny storage/
├── includes/
│   ├── config.php               # ★ "DATABASE KONTEN" — SEMUA pengaturan & konten situs
│   ├── functions.php            # Keamanan, helper, guard versi PHP (sintaks 8.0)
│   ├── php85.php                # ★ Satu-satunya berkas ber-sintaks PHP 8.5
│   ├── header.php               # Kerangka atas: meta SEO, JSON-LD, navigasi
│   ├── footer.php               # Footer + kredit (WAJIB — jangan dihapus)
│   ├── page-hero.php            # Hero halaman dalam
│   ├── content-blog.php         # ★ Artikel blog — tambah artikel di sini
│   ├── content-studi-kasus.php  # ★ Studi kasus — ganti dengan proyek nyata
│   ├── content-testimoni.php    # ★ Testimoni — slot kosong, isi ulasan klien asli
│   ├── content-portofolio.php   # Jenis keluaran portofolio
│   ├── content-tim.php          # Kompetensi tim
│   ├── portal-functions.php     # Mesin portal klien
│   └── admin-functions.php      # Mesin panel admin
├── scripts/
│   ├── buat-akun-admin.php      # CLI: buat/reset password admin (bcrypt)
│   ├── buat-akun-klien.php      # CLI: buat akun klien portal + password kuat
│   └── seed-portal-demo.php     # CLI: isi data demo portal
├── storage/                     # ★ "DATABASE DATA" — pesan & akun (diproteksi deny-all)
│   ├── admin/admin.json         # Hash bcrypt password admin
│   ├── klien/accounts.json      # Akun portal klien (bcrypt)
│   └── pesan-<TAHUN>-<BULAN>.jsonl  # Cadangan pesan form kontak (terbentuk otomatis)
├── assets/
│   ├── css/style.css            # Seluruh desain + sistem animasi (± 71 KB)
│   ├── js/main.js               # Seluruh interaksi (± 15 KB, vanilla)
│   ├── img/                     # Logo, favicon, og-image
│   ├── brosur/                  # 4 brosur PDF per pilar bisnis
│   ├── unduh/                   # Lead magnet PDF (checklist + brosur lengkap)
│   └── readme/                  # Aset README (banner & palet animasi)
├── deploy/                      # Auto-deploy cPanel (webhook + panduan)
└── .github/workflows/deploy.yml # GitHub Actions → FTPS (push = live 1–2 menit)
```

> Keterangan: tanda ★ = berkas yang **paling sering Anda edit**. Semua lainnya biarkan apa adanya.

---

<a id="instalasi-cepat"></a>
## 🚀 Instalasi Cepat

**Di komputer (untuk mencoba / mengedit):** butuh PHP ≥ 8.5 saja — tanpa Composer, tanpa Node.js, tanpa database.

```bash
# 1. Unduh / clone repo
git clone https://github.com/gunaracorp/nmn-corporation-web-id.git
cd nmn-corporation-web-id

# 2. Jalankan server PHP bawaan
php -S localhost:8000

# 3. Buka http://localhost:8000 di browser — selesai ✅
```

> ⚠️ Jika muncul pesan *"website ini membutuhkan PHP 8.5"* — itu **fitur pelindung**, bukan bug. Pasang PHP 8.5 dulu (di Windows: [windows.php.net/download](https://windows.php.net/download); di Mac: `brew install php`), lalu jalankan lagi.

**Ke hosting (untuk langsung online):** ikuti [📚 Tutorial Lengkap](#tutorial) di bawah — dari upload sampai live, langkah demi langkah sampai ke klik tombolnya.
<!-- TUTORIAL-START -->
<a id="tutorial"></a>
## 📚 Tutorial Lengkap dari Nol Sampai Online — Hulu ke Hilir

> **Untuk siapa tutorial ini?** Untuk **siapa pun — termasuk yang belum pernah membuat website sama sekali**. Setiap langkah ditulis sampai ke level "klik tombol yang mana". Ikuti berurutan dari Tahap 1, jangan lompat.
>
> **Butuh waktu:** ± 5 menit untuk online-nya, ± 30–60 menit untuk mengisi semua konten agar siap promosi.
>
> **Yang perlu disiapkan:** akses **cPanel hosting** (username & password dari email welcome penyedia hosting Anda) dan **browser**. Tidak perlu instal apa pun.

### 📖 Tahap 0 — Kenali Istilahnya Dulu (lewati jika sudah paham)

| Istilah | Artinya dalam tutorial ini |
|---------|---------------------------|
| **Hosting** | Komputer milik penyedia jasa (mis. juraganwebsite.web.id) yang menyimpan file website Anda dan selalu menyala 24 jam agar website bisa diakses orang lain |
| **Domain** | Alamat website Anda, mis. `nmncorporation.web.id` — diketik orang di browser untuk membuka website Anda |
| **cPanel** | "Ruang kendali" berisi menu-menu untuk mengelola hosting: upload file, ganti versi PHP, pasang SSL, buat email |
| **File Manager** | Menu di cPanel untuk melihat, mengunggah, dan mengedit file — seperti Windows Explorer versi web |
| **public_html** | Folder di hosting tempat **seluruh isi website harus diletakkan** — folder inilah yang dibuka pengunjung saat akses domain Anda |
| **ZIP / Extract** | ZIP = berkas yang dipadatkan jadi satu. Extract (ekstrak) = membongkar ZIP kembali menjadi file-file aslinya |
| **FTP / FileZilla** | Cara lain mengunggah file ke hosting lewat aplikasi khusus — opsional, hanya jika lebih suka daripada File Manager |
| **SSL / HTTPS** | Kunci keamanan yang membuat alamat website berubah `http://` → `https://` (ada gembok di browser). Umumnya **gratis** di hosting modern |
| **MultiPHP Manager** | Menu cPanel untuk memilih versi PHP — website ini butuh **PHP 8.5** |
| **phpMyAdmin** | Menu cPanel untuk mengelola database MySQL — **tidak akan Anda pakai**, karena website ini tidak butuh database (dijelaskan di [Tahap 8](#database)) |

### 🗺️ Peta Perjalanan — 10 Tahap

| Tahap | Apa yang dilakukan | Estimasi |
|-------|--------------------|----------|
| 1 | Persiapan: pastikan hosting & domain siap | 5 menit |
| 2 | Unduh & siapkan berkas website | 5 menit |
| 3 | Upload ke hosting (3 cara, pilih satu) | 10 menit |
| 4 | Aktifkan PHP 8.5 | 2 menit |
| 5 | Cek pertama: website sudah online | 3 menit |
| 6 | **Edit konten: "database" hulu (`config.php` & halaman)** | 30–60 menit |
| 7 | Pahami "database" hilir (`storage/`) — aliran data & cara baca pesan | 10 menit |
| 8 | Aktifkan admin internal & portal klien | 10 menit |
| 9 | Aktifkan SSL/HTTPS | 5 menit |
| 10 | Uji semuanya + checklist go-live | 15 menit |

---

### 🧳 Tahap 1 — Persiapan

**Centang satu per satu:**

- [ ] **Hosting aktif.** Anda punya akun hosting ber-cPanel (contoh: juraganwebsite.web.id). Kalau belum: beli paket *shared hosting* biasa — **jangan bayar mahal untuk VPS/cloud**, website ini dirancang untuk hosting biasa.
- [ ] **Domain aktif** dan sudah terhubung ke hosting (biasanya otomatis bila domain dibeli di penyedia yang sama; jika terpisah, arahkan DNS domain ke server hosting — panduan "Nameserver" ada di email welcome hosting).
- [ ] **Login cPanel berfungsi.** Buka `https://domain-anda.com/cpanel`, masukkan username & password dari email welcome. Bisa login = lanjut. (Lupa password? Reset di penyedia hosting.)
- [ ] **Tahu cara menghubungi support hosting** — nanti hanya dipakai bila menu PHP 8.5 belum tersedia (Tahap 4).

> 📌 **Simpan dulu, jangan hilang:** username cPanel, password cPanel, nama domain. Semua langkah berikutnya memakai kredensial ini.

---

### 📦 Tahap 2 — Unduh & Siapkan Berkas Website

**Cara termudah (tanpa install apa pun):**

1. Buka halaman repo ini di browser: `github.com/gunaracorp/nmn-corporation-web-id`
2. Klik tombol hijau **`<> Code`** → **`Download ZIP`**
3. File bernama `nmn-corporation-web-id-main.zip` akan terunduh ke komputer Anda
4. **Klik kanan ZIP itu → Extract All / Ekstrak di sini.** Akan muncul folder `nmn-corporation-web-id-main` berisi website lengkap
5. **Masuk ke folder itu** (jangan berhenti di luar). Yang akan Anda lihat: `index.php`, folder `assets`, folder `includes`, folder `storage`, `.htaccess`, dan file `.php` lainnya

> ⚠️ **Jebakan klasik yang harus dihindari:** yang harus diunggah ke `public_html` adalah **ISI** folder (`index.php`, `assets/`, `includes/`, dst.) — **bukan folder pembungkusnya**. Kalau salah, nanti website terbuka di `domain-anda.com/nmn-corporation-web-id-main/` alih-alih di domain utama. Tahap 3 menunjukkan cara memastikannya.

**Siapkan ZIP siap-upload (paling awet dari kesalahan):**

1. Di dalam folder hasil extract, **blok/semua-kan ISI folder** (`Ctrl+A` di dalam folder)
2. Klik kanan → **Send to → Compressed (zipped) folder** (Windows) atau *Compress* (Mac)
3. Beri nama sederhana: `nmn-website.zip` — inilah berkas yang Anda upload di Tahap 3

---

### 🚚 Tahap 3 — Upload ke Hosting (pilih **satu** dari 3 cara)

#### Cara A — Lewat File Manager cPanel ⭐ (paling mudah, tanpa install)

1. Login **cPanel** → cari dan klik menu **File Manager**
2. Di panel kiri, klik folder **`public_html`** (kadang bernama `www` atau `htdocs` — semuanya sama)
3. **Bersihkan dulu:** kalau di dalam `public_html` ada file bawaan hosting seperti `index.html`, `index.php`, atau `default.html` (halaman "selamat datang"), **hapus** (klik kanan → Delete) — kalau dibiarkan, bisa menimpa/berbenturan dengan website Anda
4. Klik tombol **Upload** (di toolbar atas) → **Select File** → pilih `nmn-website.zip` yang tadi Anda buat → tunggu progress bar mencapai **100%**
5. Kembali ke File Manager → di dalam `public_html` kini ada `nmn-website.zip` → **klik kanan ZIP itu → Extract** → pada kotak dialog, pastikan lokasi tujuan `/public_html` → klik **Extract File(s)**
6. Setelah selesai, klik **Close**. Hapus ZIP-nya (klik kanan → Delete) agar hosting rapi
7. **Verifikasi bentuk final** — di dalam `public_html` harus langsung terlihat begini:

   ```text
   public_html/
   ├── index.php      ← WAJIB ada di sini (langsung, bukan di dalam folder lain)
   ├── .htaccess
   ├── assets/
   ├── includes/
   ├── storage/
   ├── blog/, tim/, dst. (folder halaman bersih)
   ```

   Jika malah muncul folder `nmn-website` berisi semua file itu: **masuk ke folder itu → blok semua isi → klik kanan → Move** → tujuan `/public_html` → Move. Lalu hapus folder kosongnya.

✅ **Selesai upload.** Lanjut ke Tahap 4.

#### Cara B — Lewat FileZilla (jika lebih nyaman pakai aplikasi)

1. Unduh & install [FileZilla](https://filezilla-project.org) (gratis)
2. Isi kolom atas: **Host** = `ftp.domain-anda.com` atau alamat server FTP di email welcome (mis. `server.juraganwebsite.net`), **Username** & **Password** = sama dengan login cPanel, **Port** = `21` → klik **Quickconnect**
3. Panel **kiri** = komputer Anda: buka folder berisi isi website. Panel **kanan** = hosting: buka `public_html`
4. Blok **semua isi folder** di panel kiri (bukan folder pembungkusnya!) → seret (drag) ke panel kanan → tunggu sampai semua baris antrean hilang
5. Verifikasi seperti poin 7 Cara A di atas

#### Cara C — Lewat Git (untuk pengembang)

```bash
git clone https://github.com/gunaracorp/nmn-corporation-web-id.git
cd nmn-corporation-web-id
# edit yang perlu diedit, lalu:
git add -A && git commit -m "siap deploy" && git push origin main
```

Bila [auto-deploy](#update) sudah disetel, push inilah satu-satunya yang Anda perlukan — hosting ikut berubah sendiri dalam 1–2 menit.

---

### 🐘 Tahap 4 — Aktifkan PHP 8.5 (WAJIB)

1. Di cPanel, cari menu **MultiPHP Manager** (atau **Select PHP Version** — nama menu berbeda antar penyedia, fungsinya sama)
2. Centang domain Anda → pada dropdown **PHP Version**, pilih **8.5** (atau `8.5.x`) → klik **Apply / Save**
3. Jika ada opsi ekstensi (Select PHP Version): pastikan **mbstring** dicentang — secara bawaan biasanya sudah aktif

**Kalau versi 8.5 tidak ada di daftar?** Versi PHP adalah keputusan penyedia hosting. Kirim tiket/chat ke support hosting Anda — tinggal salin pesan ini:

> *Selamat siang, mohon aktifkan PHP 8.5 untuk domain saya [nama domain] melalui MultiPHP Manager. Website saya membutuhkan PHP 8.5 (rilis 20 November 2025). Terima kasih.*

Setelah hosting mengaktifkannya, ulangi langkah 1–2 di atas.

> 🛡️ **Tidak perlu takut salah versi:** bila PHP belum 8.5, website ini otomatis menampilkan **halaman pesan ramah berisi instruksi** — pengunjung tidak pernah melihat error hitam-putih atau layar putih.

---

### ✅ Tahap 5 — Cek Pertama: Website Sudah Online

1. Buka `https://domain-anda.com` di browser (coba juga mode penyamaran/incognito agar tidak terbawa cache)
2. Yang harus terlihat: **beranda navy-emas** dengan judul besar *NMN Corporation*, animasi masuk lembut, tombol WhatsApp mengambang
3. Tes cepat halaman 404: buka `https://domain-anda.com/tes-404` → harus muncul halaman 404 futuristik khusus NMN
4. Tes sitemap: buka `https://domain-anda.com/sitemap.xml` → harus muncul daftar URL (teks XML)

Jika semua tampil — **website Anda sudah LIVE** 🎉. Lanjut ke Tahap 6 untuk mengisi data agar siap dipromosikan. Jika gagal, lompat ke [🧯 Troubleshooting](#troubleshooting).

---

### ✏️ Tahap 6 — Apa Saja yang Harus Diedit: "Database" Konten

<a id="yang-diedit"></a>

**Kabar baik:** website ini memang sengaja dirancang agar 90% pengeditan berada di **SATU berkas** — `includes/config.php`. Anda tidak perlu menyentuh kode lain. Cara membukanya:

1. cPanel → **File Manager** → masuk `public_html/includes/`
2. Klik kanan `config.php` → **Edit** → **Edit** (konfirmasi) → editor teks terbuka
3. Ubah nilai di antara tanda kutip `'...'` → **Save Changes** (kanan atas) → refresh website Anda

#### 6A — Data wajib (isi 5 menit ini dulu, sisanya opsional)

| Baris di `config.php` | Nilai sekarang (contoh) | Ganti dengan | Efek di website |
|------------------------|--------------------------|--------------|-----------------|
| `contact.whatsapp` | `'6283849000708'` | Nomor WA Anda, format internasional **tanpa tanda `+`** (08xx → `628xx`) | Semua tombol WhatsApp di seluruh halaman |
| `contact.phone_display` | `'0838 4900 0708'` | Nomor yang **tampil** di web (boleh berformat) | Tampilan nomor telepon |
| `contact.email` | `'admin@nmncorporation.web.id'` | **Email penerima notifikasi** setiap ada pengunjung mengisi form kontak | Notifikasi pesan masuk |
| `contact.office_hours` | `'Senin – Jumat, 09.00 – 17.00 WIB'` | Jam operasional Anda | Seksi kontak |

**Cara kerja aman yang perlu Anda tahu:** nilai yang dikosongkan `''` **otomatis disembunyikan** dari website — jadi tidak pernah ada data palsu/palugada tampil. Alamat kantor, layanan, proses, KBLI, dan FAQ sudah terisi lengkap sesuai dokumen perusahaan.

> 📱 **Tips nomor WA daftar `whatsapp_list`:** berisi 2 baris (Direktur Utama & Manager Operasional). Ubah nama/label/nomornya sesuai penanggap yang benar, atau kosongkan list bila ingin menyembunyikan.

#### 6B — Identitas & teks perusahaan

| Blok di `config.php` | Isinya |
|----------------------|--------|
| `brand` | Nama perusahaan, singkatan, **tagline**, dan deskripsi SEO (muncul di Google) |
| `contact.address_lines` | 3 baris alamat head office + `maps_query` (kata kunci peta) |
| `contact.emails` | Daftar email + label (umum, info, keluhan, gmail cadangan) |
| `stats` | Angka statistik beranda — ada catatan *"angka faktual — jangan dilebihkan"* |

#### 6C — Layanan, katalog & FAQ

| Blok di `config.php` | Isinya | Cara edit |
|----------------------|--------|-----------|
| `services` | 6 layanan (judul, deskripsi, 3 poin) + `brosur` = jalur PDF | Salin satu blok `'icon' => ...` lalu ubah isinya; hapus blok untuk menghapus layanan |
| `katalog` | 8 kategori produk/jasa | Sama — satu blok satu kategori |
| `faq` | Pertanyaan-jawaban FAQ | Satu blok `'q' => ..., 'a' => ...` per pertanyaan |
| `process` | 5 tahap alur kerja | Satu blok `'title' + 'desc'` per tahap |
| `downloads` | Kartu unduhan lead magnet + jalur PDF | Ubah `judul`/`desc`/`file` |
| `credits` | Kredit footer | **⚠️ WAJIB dipertahankan** (perizinan, design, hosting) — lihat bagian [Kredit](#kredit) |

#### 6D — Halaman konten lain (satu berkas satu halaman)

| Berkas (`includes/`) | Apa isinya | Status saat ini | Kapan harus diedit |
|-----------------------|-----------|-----------------|--------------------|
| `content-testimoni.php` | Ulasan klien | ⚠️ **Slot kosong ber-badge "Ulasan Contoh"** | **WAJIB diganti dengan ulasan klien asli (beri izin tertulis) sebelum promosi** |
| `content-studi-kasus.php` | Alur kerja per jenis kebutuhan | ⚠️ Ilustrasi ber-badge "Contoh Alur" | Ganti dengan dokumentasi proyek nyata (tampilkan nama klien hanya atas izin tertulis) |
| `content-tim.php` + `pages/tim.page.php` | Pimpinan & bagan ISO 9001:2015 | Kelima pimpinan berfoto lengkap (v3.0.6) — tanpa placeholder | Edit bio/foto di `content-tim.php`; foto ke `assets/img/tim/` (persegi 480×480, nama file jangan diubah) |
| `content-blog.php` | Artikel blog | 4 artikel edukasi sudah terisi | Tambah artikel = **salin satu blok array**, ubah `slug`, `title`, `date`, `category`, `body` — sitemap & filter menyesuaikan otomatis. **Wajib tambah shim**: salin `artikel/<slug-lain>/index.php` → `artikel/<slug-baru>/index.php`, ganti slug di dalamnya (alamat bersih aktif) |
| `content-portofolio.php` | Jenis keluaran portofolio | Terisi | Sesuaikan dengan katalog proyek nyata |

#### 6E — Logo, gambar & PDF (ganti file, bukan kode)

| Berkas | Kegunaan | Catatan saat mengganti |
|--------|----------|------------------------|
| `assets/img/logo-full.png` | Logo besar beranda | Gunakan nama file yang sama agar langsung tukar |
| `assets/img/logo-chip.png` | Logo kecil navbar/footer | Nama sama |
| `assets/img/favicon.png` + `favicon-192.png` | Ikon tab browser | Ukuran tetap (square) |
| `assets/img/og-image.jpg` | Gambar saat link dibagikan ke WA/Facebook | Rasio 1200×630 |
| `assets/brosur/brosur-01..04.pdf` | Brosur per layanan | **Nama file harus tetap sama** dengan jalur di `config.php` (`services[].brosur`), atau ubah jalurnya di config |
| `assets/unduh/*.pdf` | Lead magnet unduhan | Sama — cocokkan dengan `downloads[].file` |

Cara mengganti: File Manager → masuk folder `assets/img/` → **Upload** file baru (nama sama) → konfirmasi *overwrite/replace* → selesai. Buka `assets/readme/preview-beranda.png` di repo ini sebagai acuan tampilan target.

---

<a id="database"></a>
### 🗄️ Tahap 7 — "Database" dari Hulu ke Hilir (yang wajib Anda tahu)

> **Fakta paling penting di tutorial ini: website ini TIDAK memakai MySQL.** Anda tidak perlu membuat database, tidak perlu phpMyAdmin, tidak ada file `.sql` untuk di-import. Bagian "set up database" yang biasanya paling menakutkan untuk orang awam **hilang seluruhnya** — dan itu memang desainnya: lebih aman, lebih murah, lebih cepat, hosting termurah pun cukup.

Data website ini hidup di **dua lapisan**:

```mermaid
flowchart LR
    subgraph HULU["🎬 HULU — Database KONTEN (Anda yang isi)"]
        A["includes/config.php<br/>identitas · kontak · layanan · FAQ"]
        B["includes/content-*.php<br/>blog · studi kasus · testimoni · tim"]
    end
    subgraph TENGAH["⚙️ MESIN PHP 8.5"]
        C["Halaman PHP<br/>header · footer · templat"]
    end
    subgraph HILIR["🌊 HILIR — Database RUNTIME (terisi sendiri)"]
        D["storage/pesan-TAHUN-BULAN.jsonl<br/>cadangan pesan form kontak"]
        E["storage/klien/accounts.json<br/>akun portal klien (bcrypt)"]
        F["storage/klien/*/dokumen/<br/>berkas klien terunggah"]
        G["storage/klien/notify-log.jsonl<br/>log email otomatis"]
        H["storage/admin/admin.json<br/>hash password admin"]
    end
    A --> C
    B --> C
    C --> D
    C --> E
    C --> F
    C --> G
    C --> H
```

**Lapisan 1 — Hulu (Anda yang mengisi):** `config.php` + semua `content-*.php`. Inilah "database konten" — diisi lewat File Manager seperti di Tahap 6. Tidak ada server database yang harus berjalan; isi file = isi website.

**Lapisan 2 — Hilir (website yang mengisi sendiri):** folder `storage/`. Anda **tidak perlu membuat apa pun** — file dan subfolder terbentuk otomatis saat dibutuhkan. Folder ini **diproteksi deny-all** oleh `.htaccess`: tidak bisa diakses publik dari browser, hanya bisa dilihat lewat File Manager.

#### Bagaimana aliran data form kontak (uji paham, bukan teori)

```mermaid
flowchart TD
    A["Pengunjung isi form di #kontak"] --> B["proses-kontak.php"]
    B --> C{"Token CSRF sah?"}
    C -- tidak --> X1["❌ Tolak diam-diam"]
    C -- sah --> D{"Honeypot kosong?<br/>(bot mengisi, manusia tidak)"}
    D -- tidak --> X2["❌ Bot ditolak"]
    D -- ya --> E{"≤ 5 pesan/jam/IP?<br/>storage/ratelimit-JAM.json"}
    E -- tidak --> X3["❌ Rate limit — ditolak sementara"]
    E -- ya --> F["Sanitasi semua input"]
    F --> G["✉️ mail() ke contact.email<br/>(notifikasi Anda)"]
    F --> H["💾 Simpan cadangan:<br/>storage/pesan-TAHUN-BULAN.jsonl"]
    F --> I["↩️ Balasan otomatis ke pengunjung<br/>(bila ia mengisi email)"]
```

#### Cara membaca "database" pesan yang masuk

1. cPanel → **File Manager** → `public_html/storage/`
2. Cari berkas `pesan-2026-12.jsonl` (format nama: `pesan-` + tahun-bulan berjalan)
3. Klik kanan → **View / Edit** → setiap **satu baris = satu pesan** pengunjung (JSON: nama, email, WA, isi pesan, waktu, IP)
4. Email notifikasi juga terkirim ke `contact.email` — cek folder **Spam/Junk** saat pertama kali dan tandai *Not Spam* agar pesan berikutnya masuk kotak masuk

> 🧹 **Perawatan 1 menit per bulan (opsional):** berkas `ratelimit-*.json` otomatis berganti per jam dan bisa dihapus kapan pun tanpa efek samping. Jangan menghapus `accounts.json`, `admin.json`, atau folder `dokumen/` — itu data akun & berkas klien.
>
> 🔔 **Bila email notifikasi tidak terkirim** (beberapa hosting mematikan `mail()`): pesan **tetap aman** tersimpan di `pesan-*.jsonl` — inilah fungsi cadangan dua jalurnya. Aktifkan juga `form.notify` tetap `true` dan tanyakan ke hosting bila fungsi mail() di-nonaktifkan.

#### "Tapi kalau saya INGIN pakai MySQL?"

Bisa — nanti, kalau memang sudah dibutuhkan (misalnya nanti di [Roadmap fase E](#roadmap) saat transaksi QRIS/invoice otomatis). Untuk kebutuhan sekarang (website korporat + portal klien + pesan + dokumen), lapisan file di atas sudah mencakup semuanya, jauh lebih mudah di-backup (tinggal unduh folder `storage/`), dan **nol konfigurasi**. Mengaktifkan MySQL hanya untuk "biar ada" justru menambah satu titik rusak tanpa manfaat.

---

### 👤 Tahap 8 — Aktifkan Admin Internal & Portal Klien

Website ini punya dua "pintu belakang" yang perlu Anda aktifkan sekali saja:

| Pintu | URL | Untuk siapa |
|-------|-----|-------------|
| **Portal klien** | `domain-anda.com/portal.php` | Klien Anda: melihat status pekerjaan (`PM-2026-001` dst.), riwayat perubahan, unggah/unduh dokumen |
| **Admin internal** | `domain-anda.com/admin.php` | Tim NMN: mengelola semua klien dari satu panel, perbarui tahap + catatan, lihat log email |

**Membuat akun admin (sekali saja):**

1. **Jika hosting menyediakan Terminal** (cPanel → menu *Terminal* — umumnya ada di shared hosting): ketik:
   ```bash
   cd ~/public_html
   php scripts/buat-akun-admin.php
   ```
2. Skrip menampilkan **password kuat sekali saja** — catat di pengelola password, jangan kirim lewat chat
3. **Jika tidak ada Terminal:** jalankan perintah yang sama di komputer lokal (butuh PHP 8.5 terpasang), lalu upload hasilnya: berkas `storage/admin/admin.json` ke hosting via File Manager (overwrite)

**Membuat akun klien (per klien):**

```bash
# buat akun baru — password kuat dibuat otomatis dan tampil SEKALI:
php scripts/buat-akun-klien.php nama-klien "Nama Kontak" "PT Perusahaan Klien"
# reset password akun yang sudah ada:
php scripts/buat-akun-klien.php nama-klien --reset
```

Kredensial dikirim ke klien lewat WhatsApp/email. Setelah selesai, berkas `storage/klien/accounts.json` harus ikut ter-deploy (bila pakai Git: `git add -f storage/klien/accounts.json && git commit && git push`; bila manual: upload file itu ke `storage/klien/`).

*(Bila ingin melihat portal dengan isi demo dulu: `php scripts/seed-portal-demo.php` mengisi contoh permintaan & dokumen demo — khusus percobaan, hapus datanya sebelum dipakai klien riil.)*

---

### 🔒 Tahap 9 — Aktifkan SSL/HTTPS (gembok hijau)

1. cPanel → cari menu **SSL/TLS Status** (atau *Let's Encrypt SSL / AutoSSL*)
2. Pilih domain Anda → klik **Run AutoSSL** / **Install Let's Encrypt** — **gratis**, biasanya jadi dalam 1–5 menit
3. Buka `https://domain-anda.com` — pastikan ada ikon **gembok** di address bar

**Aktifkan paksa HTTPS (setelah gembok muncul — jangan sebelum):**

1. File Manager → `public_html` → klik kanan **`.htaccess`** → Edit
2. Cari blok berlabel `# OPSIONAL — buka komentar dua blok di bawah setelah SSL aktif`
3. Hapus tanda `#` di awal baris-baris berikut (sehingga berubah menjadi aktif):

```apache
  # SEBELUM (nonaktif):
  # RewriteCond %{HTTPS} off
  # RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]
  #
  # RewriteCond %{HTTP_HOST} !^www\. [NC]
  # RewriteRule ^(.*)$ https://www.%{HTTP_HOST}/$1 [R=301,L]

  # SESUDAH (aktif):
  RewriteCond %{HTTPS} off
  RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]

  RewriteCond %{HTTP_HOST} !^www\. [NC]
  RewriteRule ^(.*)$ https://www.%{HTTP_HOST}/$1 [R=301,L]
```

4. **Save Changes** → buka `http://domain-anda.com` (tanpa s) → harus otomatis **berpindah** ke `https://www.`

> ⚠️ **Jangan buka blok HTTPS sebelum SSL aktif** — akan menyebabkan *redirect loop* (browser menolak membuka). Kalau sampai terjadi: buka `.htaccess` lagi dan pasang kembali tanda `#` pada keempat baris itu.

---

### 🧪 Tahap 10 — Uji Semuanya + Checklist Go-Live

Lakukan uji berikut sekali sebelum mengumumkan website (semua alamat memakai domain Anda):

| # | Uji | Cara | Hasil yang benar |
|---|-----|------|------------------|
| 1 | Beranda | Buka domain | Beranda navy-emas + animasi hero masuk |
| 2 | Halaman dalam | Buka `/studi-kasus/`, `/blog/`, `/tim/`, `/portofolio/` | Semua tampil utuh dengan hero judul; URL lama `*.php` otomatis 301 ke alamat bersih |
| 3 | Form kontak | Isi form di `#kontak` → Kirim | Muncul pesan sukses; **email masuk ke `contact.email`** (cek Spam saat pertama); pesan tercatat di `storage/pesan-*.jsonl` |
| 4 | Anti-spam | Kirim 6 pesan beruntun dari IP yang sama | Pesan ke-6 **ditolak** (rate limit 5/jam) — tanda proteksi bekerja |
| 5 | Halaman 404 | Buka `/tes-404` | Halaman 404 futuristik NMN |
| 6 | Sitemap & robots | Buka `/sitemap.xml` dan `/robots.txt` | Daftar URL & aturan crawl |
| 7 | Tombol WhatsApp | Klik tombol WA mengambang | Membuka wa.me dengan nomor & teks otomatis |
| 8 | Brosur & unduhan | Klik salah satu brosur layanan + kartu unduhan | PDF terunduh |
| 9 | Portal klien | Buka `/portal.php` → login akun demo/klien | Dashboard status muncul |
| 10 | Admin internal | Buka `/admin.php` → login admin | Panel admin muncul; ubah status 1 permintaan → email otomatis terkirim ke klien |
| 11 | HTTPS | Buka `http://...` (tanpa s) | Otomatis pindah ke `https://www.` |
| 12 | Ponsel | Buka website di HP | Rapi, animasi tetap halus (otomatis lebih hemat di layar kecil) |

#### ✅ Checklist Go-Live (centang semua sebelum promosi)

- [ ] Website online di domain utama, PHP 8.5 aktif
- [ ] `includes/config.php` sudah diisi: nomor WA, telepon tampil, email notifikasi, jam operasional
- [ ] Testimoni klien asli menggantikan slot "Ulasan Contoh" (izin tertulis klien)
- [ ] Studi kasus diganti dengan proyek nyata (atau biarkan ber-badge "Contoh Alur" sampai datanya ada — jangan pernah mengklaim klien fiktif)
- [ ] Profil personel tim dipasang bila sudah disetujui untuk dipublikasikan
- [ ] SSL aktif + blok force-HTTPS di `.htaccess` sudah dibuka
- [ ] Form kontak teruji: email notifikasi masuk + cadangan JSONL tercatat
- [ ] Akun admin dibuat & password tersimpan di pengelola password
- [ ] Akun portal klien pertama dibuat & dikirim ke klien
- [ ] Daftarkan **Google Business Profile** secara manual di business.google.com memakai alamat Head Office Botanica (langkah ini memang manual, di luar kode)
- [ ] Backup awal diunduh (cPanel → Backup → Download a Home Directory Backup)
- [ ] Kredit footer tetap utuh — **jangan dihapus** (lihat [Kredit](#kredit))

---

<a id="troubleshooting"></a>
## 🧯 Troubleshooting — Gejala → Penyebab → Obat

| Gejala | Penyebab paling umum | Obat |
|--------|---------------------|------|
| Muncul halaman *"website ini membutuhkan PHP 8.5"* | Versi PHP hosting belum dipindah | Ulangi [Tahap 4](#tutorial) — MultiPHP Manager → 8.5. Bila 8.5 tak ada di daftar, minta hosting mengaktifkannya (template pesan tersedia di sana) |
| Layar putih / `Parse error` | PHP di bawah 8.5 **dan** cache server menyimpan versi lama | Pindah ke PHP 8.5, lalu kosongkan cache (cPanel → *Clear Cache* / tanya hosting) |
| `Error 500` setelah upload | Directive `.htaccess` tidak didukung konfigurasi server tertentu | Buka `Error Log` di cPanel (Metrics → Errors); lihat baris error pertama; bila berujung ke `.htaccess`, kirim isinya ke support hosting |
| Website "polos" tanpa warna/animasi | Folder `assets/` tidak ikut terupload sempurna | Pastikan `public_html/assets/css/style.css` ada dan tidak 0 KB; upload ulang folder `assets/` |
| Gambar/logo tidak berubah setelah diganti | Cache browser & cache-busting | Hard-refresh: `Ctrl+F5` (Windows) / `Cmd+Shift+R` (Mac) — versi aset berubah otomatis saat file diedit |
| Email notifikasi form tidak masuk | `contact.email` masih kosong / `mail()` dimatikan hosting / terjun ke Spam | Isi `contact.email`; cek folder Spam → *Not Spam*; bila hosting mematikan mail(), pesan **tetap tersimpan** di `storage/pesan-*.jsonl` |
| "Terlalu banyak pesan" saat uji form | Itu **fitur** rate limit (5 pesan/jam/IP) | Tunggu 1 jam atau hapus `storage/ratelimit-*.json` via File Manager (aman) |
| `/sitemap.xml` & `/robots.txt` 404 | `mod_rewrite` tidak aktif | Minta hosting mengaktifkan `mod_rewrite` (standar cPanel, biasanya langsung ada) |
| Redirect loop setelah buka blok HTTPS | SSL belum aktif saat blok dipaksa | Pasang kembali tanda `#` pada 4 baris HTTPS di `.htaccess`, aktifkan SSL dulu, lalu buka lagi |
| Upload dokumen portal gagal | Batas unggahan PHP server terlalu kecil | cPanel → MultiPHP INI Editor → naikkan `upload_max_filesize` & `post_max_size` (mis. 16M) |
| Lupa password admin portal | — | Jalankan ulang `php scripts/buat-akun-admin.php` (buat password baru), atau edit via lokal lalu upload `storage/admin/admin.json` |
| Gagal login klien berulang | Rate limit login (proteksi brute force) — berkas `storage/klien/login-fail.json` | Tunggu jeda; bila perlu reset, hapus `login-fail.json` lewat File Manager |
| Muncul `Permission denied` di `storage/` | Izin folder/file keliru | Set folder `755`, file `644` (klik kanan → Permissions di File Manager) |

---

## ❓ FAQ Deploy

<details>
<summary><b>Apakah wajib pakai VPS atau server mahal?</b></summary>
<br/>
Tidak. Shared hosting biasa cukup — website ini memang dirancang khusus untuk itu: PHP murni, tanpa Composer/Node, tanpa database, total aset kecil. Hosting termurah sekalipun mampu menjalankannya dengan cepat.
</details>

<details>
<summary><b>Apakah benar tidak perlu MySQL sama sekali?</b></summary>
<br/>
Benar. Konten tersimpan sebagai file PHP (config & content-*.php), data runtime (pesan, akun, dokumen) tersimpan di folder <code>storage/</code> yang diproteksi. Tidak ada langkah "import database .sql" dalam deploy website ini.
</details>

<details>
<summary><b>Bisa dipasang di subdomain atau subfolder?</b></summary>
<br/>
Bisa. Letakkan seluruh isi website di folder subdomain (mis. <code>nmn.domain-anda.com</code>) atau subfolder (<code>domain-anda.com/nmn/</code>). Pastikan <code>index.php</code> langsung ada di folder itu. Sitemap & robots otomatis mengikuti host.
</details>

<details>
<summary><b>Hostingu belum mendukung PHP 8.5 — apakah bisa dipaksa jalan di 8.1/8.2?</b></summary>
<br/>
Website ini memakai fitur khusus 8.5 (pipe operator, array_first, NoDiscard) sehingga butuh 8.5 sungguhan. Di versi lebih lama yang muncul adalah pesan ramah berisi instruksi upgrade — bukan error. Pilih hosting yang menyediakan 8.5, atau minta hosting saat ini mengaktifkannya.
</details>

<details>
<summary><b>Bagaimana backup berkala?</b></summary>
<br/>
cPanel → <b>Backup</b> → <i>Download a Home Directory Backup</i>. Atau minimal: unduh <code>storage/</code> (data klien & pesan) dan simpan berkas yang Anda edit. Sebelum setiap update besar, backup dulu — pemulihan tinggal upload ulang.
</details>

<details>
<summary><b>Setiap ganti konten, pengunjung masih lihat versi lama?</b></summary>
<br/>
CSS/JS memiliki cache-busting otomatis: begitu berkasnya diedit, versi URL ikut berubah sehingga browser memuat versi baru. Konten PHP tidak di-cache. Bila masih terlihat lama, hard-refresh <code>Ctrl+F5</code>.
</details>

---

<a id="update"></a>
## 🔄 Meng-update Website (3 Metode)

| Metode | Cocok untuk | Langkah inti |
|--------|-------------|--------------|
| **1. File Manager** (sesekali edit kecil) | Ganti 1–3 berkas | Edit langsung online: klik kanan berkas → Edit → Save. Untuk gambar/PDF: Upload → overwrite |
| **2. FileZilla** (banyak berkas sekaligus) | Update massal | Seret berkas dari panel kiri ke `public_html` di panel kanan → konfirmasi overwrite |
| **3. Git + Auto-Deploy** ⭐ | Yang biasa git | `git push` → hosting berubah sendiri 1–2 menit |

**Menyetel Auto-Deploy ala Vercel (sekali, ± 5 menit):**

1. Cari kredensial FTP di cPanel (menu **FTP Accounts**; `FTP_SERVER` = alamat server FTP di email welcome hosting)
2. GitHub → repo ini → **Settings → Secrets and variables → Actions → New repository secret** — buat tiga secret:
   - `FTP_SERVER` → mis. `server.juraganwebsite.net`
   - `FTP_USERNAME` → username FTP/cPanel
   - `FTP_PASSWORD` → password FTP/cPanel
3. Selesai — workflow `.github/workflows/deploy.yml` yang sudah tersedia akan otomatis mengunggah perubahan **setiap push ke `main`** (protokol FTPS). Panduan lengkap 3 metode + webhook alternatif: [`deploy/README-AUTO-DEPLOY.md`](deploy/README-AUTO-DEPLOY.md)

> 🛡️ **Aturan emas update:** backup dulu (Home Directory Backup), update, uji beranda + form kontak, baru lanjut.
<!-- TUTORIAL-END -->

---

<a id="roadmap"></a>
## 🗺️ Roadmap — 99 Langkah Menuju Super Aplikasi

Perjalanan penyempurnaan terstruktur: **33 siklus upgrade, tiap 3 hari (± 99 hari kalender)**. Detail lengkap tiap langkah & KPI: [`ROADMAP.md`](ROADMAP.md).

| Fase | Langkah | Fokus Utama | Status |
|------|---------|-------------|--------|
| A — Fondasi & Peluncuran | 1–9 | Deploy, SSL, kontak, analitik, QA, backup | ✅ Selesai |
| B — Konten & Kredibilitas | 10–18 | Studi kasus, portofolio, blog SEO, testimoni | ✅ Selesai |
| C — Menangkap Prospek | 19–27 | WhatsApp, auto-responder, lead magnet, A/B test | ✅ Selesai |
| D — Portal Klien v1 | 28–36 | Login klien, upload dokumen, status berkas, admin internal, email otomatis, audit | ✅ Selesai |
| E — Transaksi Digital | 37–45 | QRIS/VA, invoice otomatis, e-signature, SLA | ⏳ Berikutnya |
| F — Data, GIS & Peta | 46–54 | Peta interaktif, cek tata ruang, validasi SHP | ⬜ |
| G — Otomasi & Kecerdasan | 55–63 | Chatbot AI, draf SPPL otomatis, OCR | ⬜ |
| H — Kinerja, Keamanan & Kepatuhan | 64–72 | Hardening, pentest, UU PDP, WCAG | ⬜ |
| I — Ekspansi Pasar & Integrasi | 73–81 | Bahasa Inggris, mitra, webinar, kampanye | ⬜ |
| J — Ekosistem & Komunitas | 82–90 | Akademi, knowledge base, komunitas, SDM | ⬜ |
| K — Enterprise-Ready & Inovasi | 91–99 | PWA, SSO, API publik, audit trail, redesign v2 | ⬜ |

**Ritme tiap siklus (3 hari):** hari 1–2 eksekusi 3 langkah → hari 3 pengujian (PHP lint, uji form, Lighthouse, backup, changelog) → tinjauan fase tiap 9 langkah. *Progress per 28 November 2026: Langkah 1–36 tuntas.*

---

## 🤝 Kontribusi

- **Menemukan masalah?** Buka **Issues** di repo ini dengan judul jelas + langkah mereproduksi + tangkapan layar.
- **Mau berkontribusi kode?** Fork → buat branch (`fitur/nama-fitur`) → commit → Pull Request. Pastikan `php -l` bersih untuk berkas PHP yang disentuh dan tampilan masih lolos uji di ponsel.
- **Klien NMN?** Kirim testimoni, foto proyek, dan data studi kasus ke `admin@nmncorporation.web.id` — penayangan memakai nama perusahaan hanya dengan izin tertulis.

---

<a id="kredit"></a>
## 📜 Status & Kredit

| | |
|--|--|
| **Versi** | v3.0.0 — Full Animation Ringan, Palet Ter-Audit WCAG, PHP 8.5 |
| **Tanggal rilis** | 29 November 2026 |
| **Arsitektur** | PHP 8.5 murni · zero database · zero framework · satu CSS + satu JS |
| **Lisensi** | Hak cipta © **PT. Naharani Mandala Niaga** — dilarang dipublikasikan ulang tanpa izin |

**Kredit yang dipasang di footer website — WAJIB dipertahankan di `includes/footer.php` dan `config.php`:**

| Peran | Pihak | Situs |
|-------|-------|-------|
| Konsultan Perizinan | Gugun Gunara — Top Konsultan | [topkonsultan.web.id](https://topkonsultan.web.id) |
| Perizinan by | Pusat Perizinan | [pusatperizinan.com](https://www.pusatperizinan.com) |
| Design by | digiman.id (PT Digital Bisnis Manajemen) | [digiman.id](https://digiman.id) |
| Hosting by | juraganwebsite.web.id | [juraganwebsite.web.id](https://juraganwebsite.web.id) |

**Kontak resmi perusahaan** (terverifikasi dari dokumen internal):

| Saluran | Detail |
|---------|--------|
| Head Office | Botanica, Jl. Dr Djunjunan No. 143-149, GF-C08, Pajajaran, Kec. Cicendo, Kota Bandung, Jawa Barat 40161 |
| WhatsApp — Direktur Utama | Ms. Na Hari Andazani — 0838 4900 0708 |
| WhatsApp — Manager Operasional | Mr. Ramayandi — 0851 8725 8026 |
| Email | admin@ · info@ · cs@ **nmncorporation.web.id** · nmn.corporated@gmail.com |
| Jam operasional | Senin – Jumat, 09.00 – 17.00 WIB |

---

<div align="center">

<img src="assets/readme/footer.svg" alt="NMN Corporation — footer README" width="100%"/>

**Berkas lain yang membantu:** [`PANDUAN-DEPLOY.txt`](PANDUAN-DEPLOY.txt) · [`CHANGELOG.md`](CHANGELOG.md) · [`ROADMAP.md`](ROADMAP.md) · [`AUDIT-PORTAL.md`](AUDIT-PORTAL.md) · [`deploy/README-AUTO-DEPLOY.md`](deploy/README-AUTO-DEPLOY.md)

*Terima kasih sudah membaca sampai bawah — sekarang lanjut ke [Tahap 1](#tutorial) dan buat website Anda live hari ini.* 🚀

</div>

---
