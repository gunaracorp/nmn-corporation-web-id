<?php
/**
 * NMN CORPORATION — Konfigurasi Situs
 * PT. Naharani Mandala Niaga
 * Head Office: Botanica, Jl. Dr Djunjunan No. 143-149, GF-C08,
 * Pajajaran, Kec. Cicendo, Kota Bandung, Jawa Barat 40161
 *
 * Ubah nilai di bawah ini tanpa menyentuh kode lain.
 */

return [

    // ── Identitas ────────────────────────────────────────────────────────
    'brand' => [
        'name'        => 'NMN Corporation',
        'legal'       => 'PT. Naharani Mandala Niaga',
        'short'       => 'NMN',
        'tagline'     => 'Satu Gerbang Perizinan, Tata Ruang & Kepatuhan Lingkungan',
        'description' => 'NMN Corporation (PT. Naharani Mandala Niaga) — konsultan perizinan berusaha, kesesuaian tata ruang, dokumen lingkungan, AMDALNET, dan pemetaan GIS berbasis di Bandung, melayani seluruh Indonesia.',
    ],

    // ── Kontak (isi data asli; kosongkan agar tidak tampil) ─────────────
    'contact' => [
        'address_lines' => [
            'Botanica, Jl. Dr Djunjunan No. 143-149, GF - C08',
            'Pajajaran, Kec. Cicendo, Kota Bandung',
            'Jawa Barat, 40161',
        ],
        'maps_query'    => 'Botanica Jl. Dr Djunjunan No. 143-149 GF-C08 Pajajaran Cicendo Bandung',
        // WA format internasional tanpa tanda plus, contoh: '6281234567890'
        'whatsapp'      => '',
        'phone_display' => '',   // contoh: '(022) 0000-0000'
        'email'         => '',   // contoh: 'halo@nmncorporation.id' — dipakai juga tujuan notifikasi form
        'office_hours'  => 'Senin – Jumat, 09.00 – 17.00 WIB',
    ],

    // ── Navigasi utama ───────────────────────────────────────────────────
    // 'href' diberikan untuk halaman terpisah; tanpa 'href' = anchor di beranda.
    'nav' => [
        ['id' => 'beranda',     'label' => 'Beranda',     'href' => 'index.php#beranda'],
        ['id' => 'layanan',     'label' => 'Layanan',     'href' => 'index.php#layanan'],
        ['id' => 'proses',      'label' => 'Proses',      'href' => 'index.php#proses'],
        ['id' => 'studi-kasus', 'label' => 'Studi Kasus', 'href' => 'studi-kasus.php'],
        ['id' => 'blog',        'label' => 'Blog',        'href' => 'blog.php'],
        ['id' => 'faq',         'label' => 'FAQ',         'href' => 'index.php#faq'],
        ['id' => 'kontak',      'label' => 'Kontak',      'href' => 'index.php#kontak'],
    ],

    // ── Layanan (data-driven) ────────────────────────────────────────────
    'services' => [
        [
            'icon'   => 'license',
            'brosur' => 'assets/brosur/brosur-01-perizinan-berusaha.pdf',
            'title'  => 'Perizinan Berusaha & Legalitas',
            'desc'   => 'Pengurusan NIB melalui OSS-RBA, dokumen pendirian, dan konsolidasi legalitas perusahaan agar seluruh izin usaha Anda sah, tertib, dan siap audit.',
            'points' => ['NIB & OSS-RBA', 'SK Pendirian Perusahaan', 'Konsolidasi Dokumen Legalitas'],
        ],
        [
            'icon'   => 'map',
            'brosur' => 'assets/brosur/brosur-02-tata-ruang-kkpr.pdf',
            'title'  => 'Kesesuaian Tata Ruang & Verifikasi Lokasi',
            'desc'   => 'Verifikasi titik koordinat dan tapak proyek terhadap RTRW & RDTR, termasuk permohonan penilaian kesesuaian kegiatan pemanfaatan ruang.',
            'points' => ['Verifikasi Titik & Tapak', 'Kajian RTRW / RDTR', 'Peta Referensi Koordinat'],
        ],
        [
            'icon'   => 'leaf',
            'brosur' => 'assets/brosur/brosur-03-dokumen-lingkungan.pdf',
            'title'  => 'Dokumen Lingkungan',
            'desc'   => 'Penyusunan SPPL pernyataan mandiri, UKL-UPL, hingga AMDAL — disusun sesuai jenis risiko kegiatan dan ketentuan yang berlaku.',
            'points' => ['SPPL Pernyataan Mandiri', 'UKL-UPL', 'AMDAL Terintegrasi'],
        ],
        [
            'icon'   => 'cloud',
            'brosur' => 'assets/brosur/brosur-04-amdalnet-pengarsipan.pdf',
            'title'  => 'AMDALNET & Pengarsipan Digital',
            'desc'   => 'Pengunggahan dan perbaikan format dokumen pada platform AMDALNET: paket shapefile, peta lampiran, hingga penyeragaman berkas teknis.',
            'points' => ['Unggah & Perbaikan Berkas', 'Seragam Format SHP', 'Pengarsipan Rapi'],
        ],
        [
            'icon'   => 'pin',
            'brosur' => 'assets/brosur/brosur-05-gis-pemetaan.pdf',
            'title'  => 'GIS & Pemetaan Teknis',
            'desc'   => 'Pembuatan shapefile titik dan poligon proyek pada sistem proyeksi WGS 84, data atribut tapak, serta peta lokasi siap unduh untuk kebutuhan perizinan.',
            'points' => ['Shapefile Titik & Poligon', 'Data Atribut Tapak', 'Peta Siap Unduh'],
        ],
        [
            'icon'   => 'chart',
            'brosur' => 'assets/brosur/brosur-06-konsultasi-manajemen.pdf',
            'title'  => 'Konsultasi & Manajemen Bisnis',
            'desc'   => 'Pendampingan kepatuhan usaha: peta jalan perizinan, monitoring kewajiban berkala, dan administrasi perusahaan yang tertib sejak awal.',
            'points' => ['Peta Jalan Perizinan', 'Monitoring Kewajiban', 'Administrasi Tertib'],
        ],
    ],

    // ── Alur proses ──────────────────────────────────────────────────────
    'process' => [
        ['title' => 'Konsultasi Awal',            'desc' => 'Peta kebutuhan Anda, tanpa biaya. Kami dengarkan rencana usaha dan lokasi proyek.'],
        ['title' => 'Audit Kebutuhan Dokumen',    'desc' => 'Analisis jenis risiko kegiatan, status tata ruang, dan seluruh izin yang wajib dimiliki.'],
        ['title' => 'Penyusunan & Verifikasi',    'desc' => 'Dokumen, pemetaan, dan data teknis disusun lalu diverifikasi silang sebelum diajukan.'],
        ['title' => 'Pengajuan ke Platform Resmi','desc' => 'Pengajuan melalui OSS-RBA, AMDALNET, atau instansi terkait sesuai jenis perizinan.'],
        ['title' => 'Monitoring hingga Terbit',   'desc' => 'Status diawaki secara berkala; Anda menerima kabar kemajuan tanpa harus menagih.'],
    ],

    // ── Statistik (angka faktual internal — jangan dilebihkan) ──────────
    'stats' => [
        ['value' => 6,  'suffix' => '',  'label' => 'Bidang Layanan Terintegrasi'],
        ['value' => 5,  'suffix' => '',  'label' => 'Tahap Proses Terstandar'],
        ['value' => 2,  'suffix' => '',  'label' => 'Platform Resmi (OSS-RBA & AMDALNET)'],
        ['value' => 24, 'suffix' => 'j', 'label' => 'Komitmen Respons Awal'],
    ],

    // ── FAQ ──────────────────────────────────────────────────────────────
    'faq' => [
        [
            'q' => 'Apa yang dimaksud NIB dan mengapa penting?',
            'a' => 'Nomor Induk Berusaha (NIB) adalah identitas usaha pada OSS-RBA yang berlaku sebagai dokumen perizinan tunggal. Tanpa NIB, usaha Anda belum dianggap legal dan sulit mengakses perizinan lanjutan, perbankan, maupun tender.',
        ],
        [
            'q' => 'Proyek saya harus mulai dari tata ruang atau izin usaha?',
            'a' => 'Selalu mulai dari tata ruang. Kesesuaian lokasi menentukan jenis perizinan dan dokumen lingkungan yang disyaratkan. Kami verifikasi lebih dahulu agar Anda tidak mengeluarkan biaya pada jalur yang keliru.',
        ],
        [
            'q' => 'Apakah SPPL, UKL-UPL, dan AMDAL berbeda?',
            'a' => 'Ya, ketiganya ditentukan oleh tingkat risiko kegiatan: SPPL untuk risiko rendah (pernyataan mandiri), UKL-UPL untuk risiko menengah, dan AMDAL untuk kegiatan berisiko besar. Kami bantu menentukan jalur yang tepat sejak awal.',
        ],
        [
            'q' => 'Apa itu AMDALNET dan apa kaitannya dengan pemetaan?',
            'a' => 'AMDALNET adalah sistem elektronik untuk pengajuan dokumen lingkungan. Berkas teknis di dalamnya — termasuk peta dan shapefile tapak proyek — harus memenuhi format baku; di sinilah layanan GIS kami mengambil peran.',
        ],
        [
            'q' => 'Di mana kantor NMN Corporation dan bagaimana proses kerja?',
            'a' => 'Head Office kami di Botanica, Jl. Dr Djunjunan No. 143-149, GF-C08, Pajajaran, Kec. Cicendo, Kota Bandung. Konsultasi dapat dilakukan langsung, melalui daring, maupun kunjungan ke lokasi proyek Anda di seluruh Indonesia.',
        ],
    ],

    // ── Footer credits (WAJIB — jangan dihapus) ──────────────────────────
    'credits' => [
        ['label' => 'Perizinan by', 'name' => 'PT Top Konsultan Internasional', 'url' => 'https://www.pusatperizinan.com',   'domain' => 'pusatperizinan.com'],
        ['label' => 'Design by',    'name' => 'digiman.id (PT Digital Bisnis Manajemen)', 'url' => 'https://digiman.id',      'domain' => 'digiman.id'],
        ['label' => 'Hosting by',   'name' => 'juraganwebsite.web.id',           'url' => 'https://juraganwebsite.web.id',    'domain' => 'juraganwebsite.web.id'],
    ],

    // ── Keamanan form ────────────────────────────────────────────────────
    'form' => [
        'notify'      => true,   // kirim notifikasi email jika 'contact.email' terisi
        'store'       => true,   // simpan pesan ke storage/ sebagai cadangan
        'max_per_ip'  => 5,      // maksimal pesan per jam per IP
    ],
];
