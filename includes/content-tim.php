<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Struktur Pimpinan & Manajemen (v2.0)
 *
 * Data sesuai susunan calon pendiri yang ditetapkan perusahaan:
 *   Komisaris            : Mrs. Nani Yuningsih
 *   Direktur Utama       : Ms. Na Hari Andazani
 *   Manager Operasional  : Mr. Ramayandi
 *   Manager Keuangan & Admin : Mr. Yadi Edi Sunandar
 *
 * Struktur array: 'nama', 'jabatan', 'inisial' (avatar), 'bio', 'fokus' (poin).
 * Foto personel dapat ditambahkan kemudian (key 'foto' => path) tanpa ubah markup.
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
];
