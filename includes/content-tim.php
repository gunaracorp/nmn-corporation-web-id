<?php
/**
 * NMN CORPORATION — Tim & Bidang Keahlian (Langkah 12 Roadmap)
 *
 * Menampilkan STRUKTUR KOMPETENSI tim per bidang (bukan profil personel
 * bernama — profil personel berikut foto ditambahkan setelah data dan
 * persetujuan publikasi tersedia). Satu bidang = satu unit kerja nyata.
 */

declare(strict_types=1);

return [

    [
        'icon'   => 'license',
        'unit'   => 'Unit Perizinan Berusaha',
        'role'   => 'Konsultan Perizinan',
        'fokus'  => 'Legalitas dasar dan turunan usaha pada OSS-RBA: NIB, persyaratan dasar, izin & persetujuan sektoral hingga terbit.',
        'skills' => ['NIB & profil OSS', 'Pemilihan KBLI', 'Izin sektoral', 'Konsolidasi legalitas'],
    ],
    [
        'icon'   => 'map',
        'unit'   => 'Unit Tata Ruang & KKPR',
        'role'   => 'Analis Tata Ruang',
        'fokus'  => 'Verifikasi titik dan tapak terhadap RTRW/RDTR, konfirmasi KKPR, serta kajian kesesuaian kegiatan pemanfaatan ruang.',
        'skills' => ['Analisis RDTR/RTRW', 'Konfirmasi KKPR', 'Kajian kesesuaian', 'Peta zonasi'],
    ],
    [
        'icon'   => 'leaf',
        'unit'   => 'Unit Dokumen Lingkungan',
        'role'   => 'Penyusun Dokumen Lingkungan',
        'fokus'  => 'Penetapan jalur dan penyusunan SPPL, UKL-UPL, hingga AMDAL — beserta pengawalan Persetujuan Lingkungan sampai terbit.',
        'skills' => ['Kategorisasi risiko', 'SPPL · UKL-UPL', 'Koordinasi AMDAL', 'Persetujuan Lingkungan'],
    ],
    [
        'icon'   => 'cloud',
        'unit'   => 'Unit Platform & Pengarsipan',
        'role'   => 'Pengelola Berkas Platform',
        'fokus'  => 'Pengunggahan, perbaikan format, dan tindak lanjut status berkas pada platform resmi (AMDALNET) serta penyeragaman arsip digital.',
        'skills' => ['AMDALNET', 'Penyeragaman berkas', 'Tindak lanjut status', 'Arsip digital'],
    ],
    [
        'icon'   => 'pin',
        'unit'   => 'Unit GIS & Pemetaan',
        'role'   => 'Petugas GIS',
        'fokus'  => 'Pembuatan shapefile titik/poligon WGS 84, atribut tapak, dan peta referensi berformat baku untuk kebutuhan platform maupun instansi.',
        'skills' => ['Shapefile WGS 84', 'Peta referensi', 'Validasi geometri', 'Data atribut tapak'],
    ],
    [
        'icon'   => 'chart',
        'unit'   => 'Unit Manajemen Proyek',
        'role'   => 'Project Controller',
        'fokus'  => 'Penghubung tunggal klien: peta jalan perizinan, tenggat, dan monitoring kewajiban berkala — satu laporan untuk semua unit.',
        'skills' => ['Peta jalan perizinan', 'Kendali tenggat', 'Laporan tunggal', 'Monitoring kewajiban'],
    ],
];
