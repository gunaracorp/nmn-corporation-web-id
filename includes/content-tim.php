<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Struktur Pimpinan & Manajemen (v2.1)
 *
 * Data sesuai susunan calon pendiri yang ditetapkan perusahaan:
 *   Komisaris            : Mrs. Nani Yuningsih
 *   Direktur Utama       : Ms. Na Hari Andazani
 *   Manager Operasional  : Mr. Ramayandi
 *   Manager Keuangan & Admin : Mr. Yadi Edi Sunandar
 *   Senior Konsultan Manajemen Bisnis dan Perizinan : Gugun Gunara (mitra)
 *
 * Struktur array: 'nama', 'jabatan', 'inisial', 'bio', 'fokus' (poin).
 * FOTO: slot foto sengaja dikosongkan — foto sedang disiapkan. Saat foto sudah ada:
 *   1) unggah ke assets/img/tim/ (contoh nama: nani.jpg, na.jpg, ramayandi.jpg, yadi.jpg, gugun.jpg)
 *   2) tambahkan key 'foto' => 'assets/img/tim/<nama>.jpg' pada orang bersangkutan.
 * Tim.php otomatis menampilkan foto; tanpa key 'foto' tampil placeholder "Foto menyusul".
 * Konsultan mitra punya key 'mitra' (array label/url/domain) untuk backlink jaringannya.
 */

declare(strict_types=1);

return [

    [
        'nama'    => 'Nani Yuningsih',
        'sapaan'  => 'Mrs. Nani Yuningsih',
        'jabatan' => 'Komisaris',
        'inisial' => 'NY',
        'bio'     => 'Mengawal arah strategis dan tata kelola perusahaan — memastikan setiap langkah pengadaan, produksi, dan ekspansi berjalan di atas fondasi yang sehat dan tertib.',
        'fokus'   => ['Pengawasan strategis', 'Tata kelola & kepatuhan', 'Pengendalian risiko'],
    ],
    [
        'nama'    => 'Na Hari Andazani',
        'sapaan'  => 'Ms. Na Hari Andazani',
        'jabatan' => 'Direktur Utama',
        'inisial' => 'NA',
        'bio'     => 'Memimpin keseluruhan operasi perusahaan — dari visi perdagangan besar dan konveksi hingga kemitraan dengan instansi pemerintah dan korporasi swasta.',
        'fokus'   => ['Kepemimpinan eksekutif', 'Kemitraan & pengembangan bisnis', 'Arah pilar bisnis'],
    ],
    [
        'nama'    => 'Ramayandi',
        'sapaan'  => 'Mr. Ramayandi',
        'jabatan' => 'Manager Operasional',
        'inisial' => 'RM',
        'bio'     => 'Menjaga mesin operasional tetap berputar: pengadaan multi-kategori, lini konveksi, jadwal angkutan barang, dan kesiapan armada rental setiap hari.',
        'fokus'   => ['Pengadaan & katalog', 'Produksi konveksi', 'Armada & distribusi'],
    ],
    [
        'nama'    => 'Yadi Edi Sunandar',
        'sapaan'  => 'Mr. Yadi Edi Sunandar',
        'jabatan' => 'Manager Keuangan & Admin',
        'inisial' => 'YE',
        'bio'     => 'Menjaga keuangan dan administrasi perusahaan presisi: quotation yang akurat, penagihan tertib, serta dokumentasi transaksi yang siap audit kapan pun.',
        'fokus'   => ['Keuangan & penagihan', 'Administrasi & dokumentasi', 'Administrasi pengadaan'],
    ],

    // Konsultan mitra (eksternal) — pimpinan jaringan konsultan perizinan
    [
        'nama'      => 'Gugun Gunara',
        'sapaan'    => 'Gugun Gunara',
        'jabatan'   => 'Senior Konsultan Manajemen Bisnis dan Perizinan',
        'inisial'   => 'GG',
        'konsultan' => true,
        'bio'       => 'Mendampingi NMN dalam manajemen bisnis dan pengurusan perizinan — legalitas usaha, izin, dan kepatuhan dokumen disiapkan benar sejak awal. Pimpinan Top Konsultan, Pusat Perizinan, dan Digiman.',
        'fokus'     => ['Manajemen bisnis & perizinan', 'Legalitas & kepatuhan dokumen', 'Struktur & arah bisnis'],
        'mitra'     => [
            ['label' => 'Top Konsultan',    'url' => 'https://topkonsultan.web.id',      'domain' => 'topkonsultan.web.id'],
            ['label' => 'Pusat Perizinan',  'url' => 'https://www.pusatperizinan.com',   'domain' => 'pusatperizinan.com'],
            ['label' => 'Digiman',          'url' => 'https://digiman.id',               'domain' => 'digiman.id'],
        ],
    ],
];
