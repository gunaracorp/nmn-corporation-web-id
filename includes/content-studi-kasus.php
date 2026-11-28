<?php
/**
 * NMN CORPORATION — Studi Kasus (Langkah 10 Roadmap)
 *
 * ⚠ PENTING: Entri di bawah ini adalah CONTOH ALUR KERJA STANDAR
 *   (archetype industri) untuk mendemonstrasikan fitur halaman ini.
 *   WAJIB diganti dengan dokumentasi proyek NYATA yang telah selesai —
 *   nama klien hanya ditampilkan atas izin tertulisnya.
 *   Halaman studi-kasus.php menampilkan badge "Contoh Alur" selama
 *   flag 'contoh' bernilai true.
 */

declare(strict_types=1);

return [

    [
        'slug'    => 'sppl-nib-manufaktur-jabar',
        'title'   => 'Legalitas Penuh Manufaktur Skala Menengah di Jawa Barat',
        'jenis'   => 'SPPL · NIB OSS-RBA · Verifikasi KKPR',
        'summary' => 'Ilustrasi alur standar: pengusaha manufaktur baru berlokasi di kawasan industri Jawa Barat membutuhkan legalitas operasional dalam waktu terbatas untuk memenuhi kontrak pemasok.',
        'situation' => 'Kegiatan usaha berisiko rendah–menengah menurut KBLI pabrikasi, lokasi sudah sewa, namun seluruh legalitas belum dimulai dan tenggat kontrak pemasok mendekat.',
        'steps'   => [
            'Verifikasi titik koordinat tapak terhadap RDTR kawasan — hasil: sesuai, tanpa kendala zona.',
            'Penetapan jalur dokumen lingkungan menurut risiko kegiatan: SPPL pernyataan mandiri.',
            'Penyiapan akun OSS, pemilihan KBLI yang konsisten dengan kegiatan sebenarnya, dan penerbitan NIB.',
            'Pengajuan SPPL hingga Persetujuan Lingkungan terbit sebagai prasyarat operasional.',
            'Penyerahan arsip digital seluruh dokumen kepada klien beserta peta jalan kewajiban berkala berikutnya.',
        ],
        'result'  => ['NIB terbit', 'Persetujuan Lingkungan (SPPL) terbit', 'Arsip legalitas terkonsolidasi'],
        'contoh'  => true,
    ],

    [
        'slug'    => 'ukl-upl-gudang-logistik-banten',
        'title'   => 'Dokumen Lingkungan Gudang & Pusat Logistik di Banten',
        'jenis'   => 'UKL-UPL · KKPR · Peta Referensi',
        'summary' => 'Ilustrasi alur standar: pengembang pusat logistik menempuh jalur UKL-UPL setelah konfirmasi tata ruang menetapkan kegiatannya berisiko menengah.',
        'situation' => 'Tapak berada di zona yang mengakomodasi kegiatan logistik; pemilik mengkhawatirkan siklus revisi dokumen yang berkepanjangan karena pengalaman buruk pengajuan sebelumnya.',
        'steps'   => [
            'Konfirmasi KKPR terlebih dahulu — kegiatan terbukti selaras dengan RDTR, jalur UKL-UPL ditetapkan sejak awal.',
            'Inventarisasi dampak utama: lalu lintas kendaraan berat, drainase tapak, dan kebisingan operasional.',
            'Penyusunan dokumen UKL-UPL dengan program pengelolaan yang realistis dijalankan, bukan hanya tertulis.',
            'Pengajuan melalui instansi berwenang dengan lampiran peta referensi berformat baku.',
            'Tindak lanjut hingga Persetujuan Lingkungan terbit; klien menerima kalender monitoring berkala.',
        ],
        'result'  => ['Hasil konfirmasi KKPR', 'Persetujuan Lingkungan (UKL-UPL) terbit', 'Kalender kewajiban monitoring'],
        'contoh'  => true,
    ],

    [
        'slug'    => 'amdalnet-shapefile-industri-k3s',
        'title'   => 'Penyelesaian Berkas AMDALNET & Penyeragaman Shapefile Tapak',
        'jenis'   => 'AMDALNET · Shapefile WGS 84 · Pengarsipan',
        'summary' => 'Ilustrasi alur standar: berkas kajian lingkungan usaha industri yang berulang kali dikembalikan karena lampiran pemetaan tidak memenuhi format baku platform.',
        'situation' => 'Dokumen substansi telah selesai disusun pihak lain, tetapi pengunggahan tertahan berulang: shapefile tanpa definisi proyeksi, poligon tidak tertutup, dan peta lampiran tanpa elemen wajib.',
        'steps'   => [
            'Audit berkas teknis: identifikasi seluruh kegagalan format pada lampiran pemetaan dan dokumen.',
            'Pembuatan ulang shapefile tapak pada sistem proyeksi WGS 84 dengan atribut lengkap dan geometri valid.',
            'Penyeragaman peta lampiran: judul, skala, legenda, sumber data, dan indeks lokasi disiapkan menurut syarat platform.',
            'Pengunggahan ulang ke AMDALNET disertai tindak lanjut status hingga berkas lolos verifikasi administrasi.',
            'Serah terima paket arsip digital yang tertib agar kewajiban berkala berikutnya mudah dijalankan.',
        ],
        'result'  => ['Berkas lolos verifikasi administrasi', 'Shapefile & peta standar baku', 'Arsip digital tertib'],
        'contoh'  => true,
    ],
];
