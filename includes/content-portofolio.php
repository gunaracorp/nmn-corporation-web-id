<?php
/**
 * NMN CORPORATION — Portofolio Jenis Keluaran Layanan (Langkah 11 Roadmap)
 *
 * Galeri contoh karya berupa JENIS KELUARAN (deliverable) yang dihasilkan
 * layanan NMN — bukan klaim proyek klien tertentu.
 * 'art' mengisi ilustrasi kartu: 'map' | 'shp' | 'doc' | 'grid' | 'pin' | 'chart'
 */

declare(strict_types=1);

return [

    [
        'art'    => 'map',
        'jenis'  => 'Peta Referensi Koordinat',
        'title'  => 'Peta Lokasi Tapak — Referensi Perizinan',
        'desc'   => 'Peta lokasi dengan elemen wajib lengkap: judul, indeks lokasi, skala, legenda, dan sumber data — siap dilampirkan pada permohonan maupun dokumen lingkungan.',
        'specs'  => ['WGS 84', 'PNG · PDF', 'Layout siap lampiran'],
    ],
    [
        'art'    => 'shp',
        'jenis'  => 'Shapefile Tapak',
        'title'  => 'Shapefile Titik & Poligon Proyek',
        'desc'   => 'Paket shapefile lengkap (.shp/.shx/.dbf/.prj) dengan geometri tervalidasi dan atribut tapak — mengikuti format baku pengunggahan platform resmi.',
        'specs'  => ['.shp .shx .dbf .prj', 'Geometri tervalidasi', 'Atribut lengkap'],
    ],
    [
        'art'    => 'doc',
        'jenis'  => 'Arsip Dokumen Lingkungan',
        'title'  => 'Konsolidasi & Pengarsipan Dokumen',
        'desc'   => 'Seluruh dokumen perizinan dikonsolidasikan, dinamai baku, dan diarsipkan secara digital agar kewajiban berkala berikutnya mudah dijalankan.',
        'specs'  => ['Penamaan baku', 'Struktur folder rapi', 'Cadangan digital'],
    ],
    [
        'art'    => 'grid',
        'jenis'  => 'Berkas AMDALNET',
        'title'  => 'Paket Berkas Siap Unggah AMDALNET',
        'desc'   => 'Penyeragaman format berkas teknis sesuai ketentuan platform: penamaan, struktur folder, ukuran, dan kelengkapan lampiran pemetaan.',
        'specs'  => ['Format baku platform', 'Siap unggah', 'Struktur berkas rapi'],
    ],
    [
        'art'    => 'pin',
        'jenis'  => 'Verifikasi KKPR',
        'title'  => 'Kajian Kesesuaian Tata Ruang',
        'desc'   => 'Analisis titik dan tapak terhadap RTRW/RDTR berlaku disertai peta zonasi — dasar penentuan jalur perizinan yang paling hemat waktu.',
        'specs'  => ['RTRW · RDTR', 'Peta zonasi', 'Rekomendasi jalur'],
    ],
    [
        'art'    => 'chart',
        'jenis'  => 'Peta Jalan Perizinan',
        'title'  => 'Peta Jalan Legalitas Usaha',
        'desc'   => 'Rangkuman seluruh izin, prasyarat, dan tenggat kewajiban usaha Anda dalam satu dokumen navigasi — menjadi acuan tim internal maupun mitra investasi.',
        'specs'  => ['Alur berjenjang', 'Tenggat & prasyarat', 'Format ringkas'],
    ],
];
