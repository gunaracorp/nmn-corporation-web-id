<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Studi Kasus (v2.0)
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
        'slug'    => 'setup-kantor-baru-pengadaan',
        'title'   => 'Setup Kantor Baru: Pengadaan Multi-Kategori dalam Satu Order',
        'jenis'   => 'ATK · Elektronik Kantor · Furniture · Distribusi',
        'summary' => 'Ilustrasi alur standar: perusahaan membuka kantor baru di Bandung Raya dan membutuhkan seluruh perlengkapan operasional tuntas sebelum hari pertama kerja.',
        'situation' => 'Ratusan item lintas kategori — ATK, komputer & printer, furniture, peralatan kebersihan — dengan vendor yang berbeda-beda, tenggat kantor mulai beroperasi, dan tim internal yang tidak punya waktu menagih tiap vendor.',
        'steps'   => [
            'Inventarisasi kebutuhan bersama tim klien: daftar item, volume, dan tanggal kunci per ruangan.',
            'Konsolidasi katalog dan penawaran: spesifikasi jelas, pilihan alternatif merek, harga mitra langsung.',
            'Pengadaan multi-sumber paralel dengan satu PO; progress dilaporkan berkala dalam satu kanal.',
            'QC di titik keluar: verifikasi jumlah, spesifikasi, dan kelakuan barang sebelum berangkat.',
            'Distribusi ke lokasi dengan angkutan barang kami sendiri; serah terima dituangkan dalam berita acara.',
        ],
        'result'  => ['Kantor siap operasi tepat jadwal', 'Satu order, satu jadwal, satu dokumen', 'Arsip pengadaan tertib siap audit'],
        'contoh'  => true,
    ],

    [
        'slug'    => 'seragam-kerja-kustom-tim-lapangan',
        'title'   => 'Seragam Kerja Kustom untuk Tim Lapangan dari Nol sampai Distribusi',
        'jenis'   => 'Konveksi · Tekstil · Sablon/Bordir Logo',
        'summary' => 'Ilustrasi alur standar: korporasi dengan tim lapangan besar membutuhkan seragam kerja yang seragam mutunya, akurat ukurannya, dan terdistribusi rapi per cabang.',
        'situation' => 'Produksi menjangkau banyak ukuran dan beberapa departemen, logo harus konsisten antar batch, dan pengalaman sebelumnya gagal: sampling cantik tapi produksi massal menyimpang.',
        'steps'   => [
            'Konsultasi bahan: pilihan kain (mis. cotton combed, TC, drillo) disesuaikan pola kerja tim lapangan.',
            'Sampling fisik: potongan model dan mockup sablon/bordir logo disetujui tertulis sebelum produksi.',
            'Ukuran per individu dijaring lewat formulir sederhana; matriks ukuran dikunci sebagai acuan produksi.',
            'Produksi bertahap per batch dengan QC per batch — bukan QC tunggal di akhir.',
            'Distribusi per unit/cabang lengkap dengan daftar penerima, sehingga setiap orang menerima ukurannya sendiri.',
        ],
        'result'  => ['Sampling disetujui sebelum produksi', 'Mutu konsisten antar batch', 'Distribusi per individu rapi'],
        'contoh'  => true,
    ],

    [
        'slug'    => 'distribusi-rutin-rental-truk',
        'title'   => 'Distribusi Rutin & Armada Truk Kontrak Bulanan',
        'jenis'   => 'Angkutan Barang · Rental Truk · Jadwal Terencana',
        'summary' => 'Ilustrasi alur standar: perusahaan pengadaan dengan pengiriman rutin mingguan membutuhkan armada yang bisa diandalkan tanpa membeli dan merawat truk sendiri.',
        'situation' => 'Volume pengiriman naik-turun tiap minggu; sewa armada ad-hoc membuat jadwal kacau, muatan sering tidak efisien, dan penanggungan barang tidak tertulis.',
        'steps'   => [
            'Pemetaan pola pengiriman: frekuensi, rute, estimasi berat/kubikasi, dan titik serah terima.',
            'Rekomendasi armada: kombinasi pickup dan truk sesuai profil muatan, dengan/tanpa pengemudi.',
            'Kontrak bulanan tertulis: jadwal, ketentuan penggunaan, rute, dan penanggungan disepakati di awal.',
            'Eksekusi terjadwal dengan konfirmasi H-1; perubahan muatan diakomodasi lewat mekanisme sederhana.',
            'Evaluasi bulanan: utilisasi armada ditinjau, kontrak berikutnya disesuaikan data nyata.',
        ],
        'result'  => ['Jadwal distribusi dapat diprediksi', 'Ketentuan tertulis tanpa kejutan', 'Utilisasi armada terukur'],
        'contoh'  => true,
    ],
];
