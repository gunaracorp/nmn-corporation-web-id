# Pilot Portal Klien — 3 Klien Terpilih (Langkah 36)

> Uji lapangan portal klien selama **2 minggu** dengan tiga klien terdekat sebelum dibuka umum.
> Tujuan: memastikan alur nyata (login → pantau status → upload dokumen → terima email) berjalan
> mulus di tangan klien, dan mengumpulkan umpan balik terstruktur untuk perbaikan.

## 1. Kriteria Pemilihan Klien Pilot

Pilih tiga klien dengan profil campuran ini (bukan tiga klien sejenis):

| Slot | Profil | Alasan |
|------|--------|--------|
| Pilot-1 | Klien pengadaan ATK **repeat order** (pesanan ≥ 3×) | Menguji alur status & dokumen PO yang berulang |
| Pilot-2 | Klien **konveksi/seragam** dengan batch produksi | Menguji update tahap Produksi/QC + upload surat jalan |
| Pilot-3 | Klien instansi/korporasi **paling aktif di WhatsApp** | Mengukur apakah portal benar-benar mengurangi chat tanya status |

## 2. Persiapan (Hari 0)

1. Buat akun (terminal cPanel):
   `php scripts/buat-akun-klien.php <username> "Nama Kontak" "PT Perusahaan" "email@klien.id"`
   — email wajib diisi agar notifikasi status otomatis jalan.
2. Di dashboard admin (`/admin-dashboard.php`): buat permintaan pertama klien + isi catatan
   pembuka, simpan email klien di panel admin bila belum ada.
3. Commit & push: `git add -f storage/klien/accounts.json storage/klien/*/berkas.json && git commit -m "pilot klien" && git push`.
4. Kirim undangan (template WA):

   > Selamat pagi Pak/Bu [Nama] 👋 Untuk mempermudah pantauan pesanan Anda, kami persilakan
   > memakai *Portal Klien* NMN: lihat status berkas tahap demi tahap, unduh quotation,
   > dan kirim PO/surat jalan langsung ke tim kami — 24 jam, tanpa menunggu balasan chat.
   > Akun: [username] · Password: [password] · Masuk di nmncorporation.web.id/portal.php
   > Selama 2 minggu ini mohon coba dipakai dan di akhir kami kirim 5 pertanyaan singkat.
   > Ada kendala? Langsung balas di sini. 🙏

5. Catat tanggal mulai tiap klien di tabel pilot bawah.

## 3. Jadwal & Aktivitas Selama Pilot (Minggu 1-2)

| Hari | Aktivitas Tim NMN |
|------|-------------------|
| 1 | Pastikan tiap klien berhasil login (pantau pertanyaan; bantu via WA bila macet) |
| 2-3 | Update status minimal 1× per permintaan dengan catatan kerja — cek notify-log email terkirim |
| 4 | Tanyakan singkat via WA: "apakah email status sudah sampai?" (validasi Langkah 33 di hosting) |
| 7 | Cek 1: siapa yang belum login → dorong personal; catat hambatan |
| 8-11 | Dorong klien upload 1 dokumen nyata (PO/surat jalan) lewat portal, bukan WA |
| 12 | Kirim form umpan balik (bagian 5) |
| 14 | Evaluasi: hitung KPI, putuskan perbaikan, tutup pilot |

## 4. KPI Keberhasilan Pilot

| KPI | Target | Ukur dari |
|-----|--------|-----------|
| Klien berhasil login | 3/3 tanpa bantuan ulang password | pengalaman onboarding |
| Klien login ≥ 2× selama pilot | ≥ 2/3 | pengakuan klien / cek dashboard |
| Dokumen dikirim via portal (bukan WA) | ≥ 50% dari dokumen pilot | dashboard admin → dokumen klien |
| Email notifikasi terkirim (bukan gagal) | 100% saat email klien terisi | dashboard admin → log notifikasi |
| Skor kemudahan (1-5) | ≥ 4,0 | form umpan balik |
| Penurunan "tanya status" via WA | terasa ≥ separuh | estimasi tim, catat angka kasar |

## 5. Form Umpan Balik Terstruktur (kirim di hari ke-12)

1. Seberapa mudah Anda masuk portal dan memahami status berkas? (1-5)
2. Apakah email otomatis saat status berubah membantu? (Ya / Tidak / Tidak terima email)
3. Fitur yang paling berguna bagi Anda? (status / upload dokumen / arsip / catatan tim)
4. Hal yang membingungkan atau menyulitkan? (jawaban bebas)
5. Fitur tambahan apa yang membuat Anda memakai portal lebih sering? (jawaban bebas)

## 6. Tabel Pilot (isi saat eksekusi)

| Klien | Akun | Mulai | Login pertama | Dokumen via portal | Umpan balik | Skor |
|-------|------|-------|---------------|--------------------|-------------|------|
| 【Pilot-1 — diisi saat pilot】 | | | | | | |
| 【Pilot-2 — diisi saat pilot】 | | | | | | |
| 【Pilot-3 — diisi saat pilot】 | | | | | | |

## 7. Setelah Pilot

- Perbaiki temuan top-3 (diprioritaskan dari umpan balik) → rilis v2.4.1.
- Jika KPI tercapai: buka portal untuk semua klien baru — link "Portal Klien" sudah ada di footer.
- Tulis ringkasan hasil di CHANGELOG (entri v2.4.0 telah menyediakan ruang "pilot dimulai").

*Panduan dibuat 28 November 2026 — bagian dari penyelesaian Fase D (Langkah 28-36).*
