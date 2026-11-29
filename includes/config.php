<?php
/**
 * PT. NAHARANI MANDALA NIAGA — Konfigurasi Situs (v2.0)
 * Bisnis: Perdagangan Besar · Konveksi & Tekstil · Transportasi
 * Head Office: Botanica, Jl. Dr Djunjunan No. 143-149, GF-C08,
 * Pajajaran, Kec. Cicendo, Kota Bandung, Jawa Barat 40161
 *
 * Ubah nilai di bawah ini tanpa menyentuh kode lain.
 */

return [

    // ── Identitas ────────────────────────────────────────────────────────
    'brand' => [
        'name'        => 'PT. Naharani Mandala Niaga',
        'legal'       => 'PT. Naharani Mandala Niaga',
        'short'       => 'NMN',
        'tagline'     => 'Satu Pintu Pengadaan, Konveksi & Logistik untuk Bisnis Anda',
        'description' => 'PT. Naharani Mandala Niaga (NMN) — perusahaan perdagangan besar, konveksi & tekstil, serta jasa angkutan barang dan rental kendaraan berbasis di Bandung, melayani kebutuhan pengadaan perusahaan, instansi pemerintah, dan swasta di seluruh Indonesia.',
    ],

    // ── Kontak (isi data asli; kosongkan agar tidak tampil) ─────────────
    'contact' => [
        'address_lines' => [
            'Botanica, Jl. Dr Djunjunan No. 143-149, GF - C08',
            'Pajajaran, Kec. Cicendo, Kota Bandung',
            'Jawa Barat, 40161',
        ],
        'maps_query'    => 'Botanica Jl. Dr Djunjunan No. 143-149 GF-C08 Pajajaran Cicendo Bandung',

        // WhatsApp (format internasional tanpa tanda plus): 08xx → 628xx
        'whatsapp_list' => [
            ['nomor' => '6283849000708', 'tampil' => '0838 4900 0708', 'label' => 'Direktur Utama — Ms. Na Hari Andazani'],
            ['nomor' => '6285187258026', 'tampil' => '0851 8725 8026', 'label' => 'Manager Operasional — Mr. Ramayandi'],
        ],
        // Email domain + Gmail (dengan label tampilan)
        'emails' => [
            ['alamat' => 'admin@nmncorporation.web.id',  'label' => 'Umum & Admin'],
            ['alamat' => 'info@nmncorporation.web.id',   'label' => 'Informasi & Penawaran'],
            ['alamat' => 'cs@nmncorporation.web.id',     'label' => 'Keluhan & Layanan Pelanggan'],
            ['alamat' => 'nmn.corporated@gmail.com',     'label' => 'Gmail (cadangan)'],
        ],

        // Kunci kompatibilitas (dipakai wa_link() & notifikasi form)
        'whatsapp'      => '6283849000708',
        'phone_display' => '0838 4900 0708',
        'email'         => 'admin@nmncorporation.web.id',   // tujuan notifikasi form kontak
        'office_hours'  => 'Senin – Jumat, 09.00 – 17.00 WIB',
    ],

    // ── Navigasi utama ───────────────────────────────────────────────────
    // 'href' diberikan untuk halaman terpisah; tanpa 'href' = anchor di beranda.
    'nav' => [
        ['id' => 'beranda',     'label' => 'Beranda',      'href' => 'index.php#beranda'],
        ['id' => 'layanan',     'label' => 'Pilar Bisnis', 'href' => 'index.php#layanan'],
        ['id' => 'katalog',     'label' => 'Katalog',      'href' => 'index.php#katalog'],
        ['id' => 'proses',      'label' => 'Proses',       'href' => 'index.php#proses'],
        ['id' => 'studi-kasus', 'label' => 'Studi Kasus',  'href' => 'studi-kasus.php'],
        ['id' => 'blog',        'label' => 'Blog',         'href' => 'blog.php'],
        ['id' => 'tim',         'label' => 'Tim',          'href' => 'tim.php'],
        ['id' => 'faq',         'label' => 'FAQ',          'href' => 'index.php#faq'],
        ['id' => 'kontak',      'label' => 'Kontak',       'href' => 'index.php#kontak'],
    ],

    // ── Pilar bisnis / layanan (data-driven) ────────────────────────────
    'services' => [
        [
            'icon'   => 'atk',
            'brosur' => 'assets/brosur/brosur-01-pengadaan-atk-kantor.pdf',
            'title'  => 'Pengadaan ATK & Perlengkapan Kantor',
            'desc'   => 'Alat tulis kantor, kertas, tinta printer, peralatan kantor dan kebersihan, komputer, printer, hingga furniture kantor — dikonsolidasikan dalam satu pengadaan dengan harga mitra langsung.',
            'points' => ['ATK, Kertas & Tinta', 'Komputer & Printer', 'Furniture & Kebersihan'],
        ],
        [
            'icon'   => 'tools',
            'brosur' => 'assets/brosur/brosur-02-peralatan-teknik-safety.pdf',
            'title'  => 'Peralatan Teknik & Safety Equipment',
            'desc'   => 'Perkakas, power tools, safety equipment, dan sparepart mesin untuk kebutuhan pabrik, workshop, dan proyek — dari tangan pertama dengan jaminan spesifikasi.',
            'points' => ['Perkakas & Power Tools', 'Safety Equipment (APD)', 'Sparepart Mesin'],
        ],
        [
            'icon'   => 'shirt',
            'brosur' => 'assets/brosur/brosur-03-konveksi-seragam-merchandise.pdf',
            'title'  => 'Konveksi, Seragam & Tekstil',
            'desc'   => 'Produksi dan pengadaan kain, seragam kerja, pakaian, dan perlengkapan tekstil lainnya — dari pemilihan bahan dan sampling hingga produksi massal yang konsisten.',
            'points' => ['Seragam Kerja Kustom', 'Kain & Barang Jadi Tekstil', 'Sablon & Bordir Logo'],
        ],
        [
            'icon'   => 'gift',
            'brosur' => 'assets/brosur/brosur-03-konveksi-seragam-merchandise.pdf',
            'title'  => 'Souvenir & Merchandise Korporat',
            'desc'   => 'Souvenir dan merchandise perusahaan untuk event, hadiah klien, dan perlengkapan branding — dari mockup desain hingga barang tiba di lokasi acara Anda.',
            'points' => ['Mockup & Sampling', 'Produksi Event & Klien', 'Kemasan Siap Bagi'],
        ],
        [
            'icon'   => 'truck',
            'brosur' => 'assets/brosur/brosur-04-angkutan-rental.pdf',
            'title'  => 'Angkutan Barang & Distribusi',
            'desc'   => 'Jasa angkutan barang dan distribusi pengadaan Anda — barang diambil, diangkut, dan diterima di titik yang Anda tentukan dengan jadwal yang bisa diandalkan.',
            'points' => ['Distribusi Pengadaan', 'Jadwal Terencana', 'Serah Terima Terdokumentasi'],
        ],
        [
            'icon'   => 'car',
            'brosur' => 'assets/brosur/brosur-04-angkutan-rental.pdf',
            'title'  => 'Rental Kendaraan & Armada Operasional',
            'desc'   => 'Penyewaan mobil operasional, pickup, dan truk — dengan atau tanpa pengemudi — untuk dukungan operasional harian, proyek, maupun kontrak jangka panjang.',
            'points' => ['Dengan / Tanpa Pengemudi', 'Mobil, Pickup & Truk', 'Harian hingga Bulanan'],
        ],
    ],

    // ── Katalog produk/jasa (8 kategori untuk seksi #katalog) ────────────
    'katalog' => [
        ['icon' => 'atk',   'title' => 'ATK & Kertas',               'desc' => 'Alat tulis lengkap, kertas berbagai ukuran, tinta printer, dan perlengkapan menulis kantor.'],
        ['icon' => 'desk',  'title' => 'Komputer, Printer & Furniture', 'desc' => 'Komputer, printer, dan furniture kantor untuk setup atau penambahan unit kerja.'],
        ['icon' => 'broom', 'title' => 'Peralatan Kantor & Kebersihan', 'desc' => 'Peralatan kebersihan kantor, pantry, dan kebutuhan penunjang operasional harian.'],
        ['icon' => 'gift',  'title' => 'Souvenir & Merchandise',      'desc' => 'Merchandise perusahaan, hadiah klien, dan souvenir event dengan branding Anda.'],
        ['icon' => 'tools', 'title' => 'Perkakas & Power Tools',      'desc' => 'Perkakas tangan, power tools, dan safety equipment untuk teknisi dan lapangan.'],
        ['icon' => 'gear',  'title' => 'Sparepart Mesin',             'desc' => 'Sparepart mesin dan komponen teknik untuk pabrik, workshop, dan unit operasional.'],
        ['icon' => 'shirt', 'title' => 'Kain, Seragam & Pakaian',     'desc' => 'Kain tekstil, seragam kerja, pakaian, dan perlengkapan tekstil produksi konveksi.'],
        ['icon' => 'truck', 'title' => 'Angkutan Barang & Rental',    'desc' => 'Jasa angkutan barang distribusi dan rental mobil, pickup, serta truk dengan/tanpa pengemudi.'],
    ],

    // ── Ruang lingkup usaha — KBLI terdaftar (Surat Pernyataan Pendirian) ─
    'kbli' => [
        ['kode' => '46902', 'nama' => 'Perdagangan Besar Berbagai Macam Barang',        'cat' => 'Perdagangan'],
        ['kode' => '46100', 'nama' => 'Perdagangan Besar atas Dasar Balas Jasa (Fee) atau Kontrak', 'cat' => 'Perdagangan'],
        ['kode' => '14111', 'nama' => 'Industri Pakaian Jadi (Konfeksi) dari Tekstil',  'cat' => 'Konveksi'],
        ['kode' => '46411', 'nama' => 'Perdagangan Besar Tekstil',                     'cat' => 'Konveksi'],
        ['kode' => '46412', 'nama' => 'Perdagangan Besar Pakaian',                     'cat' => 'Konveksi'],
        ['kode' => '46414', 'nama' => 'Perdagangan Besar Barang Jadi Tekstil',         'cat' => 'Konveksi'],
        ['kode' => '46415', 'nama' => 'Perdagangan Besar Perlengkapan Jahit',          'cat' => 'Konveksi'],
        ['kode' => '46413', 'nama' => 'Perdagangan Besar Alas Kaki',                   'cat' => 'Konveksi'],
        ['kode' => '52311', 'nama' => 'Jasa Pengurusan Transportasi (JPT)',            'cat' => 'Transportasi'],
    ],

    // ── Alur proses pengadaan ────────────────────────────────────────────
    'process' => [
        ['title' => 'Konsultasi & Identifikasi Kebutuhan', 'desc' => 'Daftar barang, volume, spesifikasi, dan target waktu Anda kami petakan — tanpa biaya awal.'],
        ['title' => 'Penawaran Resmi (Quotation)',         'desc' => 'Quotation dengan spesifikasi jelas, pilihan alternatif, dan harga mitra yang kompetitif.'],
        ['title' => 'Kontrak / PO & Eksekusi',             'desc' => 'Pengadaan multi-sumber dimulai; untuk konveksi, sampling disetujui dulu sebelum produksi.'],
        ['title' => 'QC, Pengiriman & Serah Terima',       'desc' => 'Kontrol kualitas di titik keluar, angkutan barang ke lokasi Anda, dan serah terima terdokumentasi.'],
        ['title' => 'Kemitraan & Restock Berkala',         'desc' => 'Evaluasi bersama, monitoring stok, dan pengulangan pesanan berikutnya jadi lebih cepat.'],
    ],

    // ── Statistik (angka faktual — jangan dilebihkan) ───────────────────
    'stats' => [
        ['value' => 9,  'suffix' => '',  'label' => 'Kode KBLI Ruang Lingkup Usaha'],
        ['value' => 3,  'suffix' => '',  'label' => 'Pilar Bisnis Terintegrasi'],
        ['value' => 2,  'suffix' => '',  'label' => 'Layanan Transportasi (Angkutan & Rental)'],
        ['value' => 24, 'suffix' => 'j', 'label' => 'Komitmen Respons Awal'],
    ],

    // ── FAQ ──────────────────────────────────────────────────────────────
    'faq' => [
        [
            'q' => 'Apa ruang lingkup usaha PT. Naharani Mandala Niaga?',
            'a' => 'Kami bergerak di tiga pilar yang saling menguatkan: perdagangan besar dan pengadaan barang (ATK, perlengkapan kantor, peralatan teknik), konveksi dan tekstil (kain, seragam kerja, pakaian), serta jasa pengurusan transportasi (angkutan barang dan rental kendaraan). Ruang lingkup kami tercatat dalam sembilan kode KBLI — termasuk KBLI 46902 perdagangan besar, KBLI 14111 industri pakaian jadi (konfeksi), dan KBLI 52311 jasa pengurusan transportasi.',
        ],
        [
            'q' => 'Apakah melayani pengadaan instansi pemerintah dan korporasi?',
            'a' => 'Ya. Kami melayani kebutuhan pengadaan instansi pemerintah, BUMN/BUMD, perusahaan swasta, maupun UMKM. Dokumen penawaran kami siapkan mengikuti prosedur pengadaan yang berlaku — quotation resmi, spesifikasi teknis, dan jadwal pengiriman yang bisa diaudit.',
        ],
        [
            'q' => 'Bisakah seragam kerja dibuat kustom dengan logo perusahaan?',
            'a' => 'Bisa. Alur konveksi kami dimulai dari konsultasi bahan (kain, warna, model), dilanjutkan sampling untuk disetujui, baru produksi massal dengan sablon atau bordir logo. Ukuran dapat diambil per individu untuk hasil yang rapi di seluruh tim Anda.',
        ],
        [
            'q' => 'Bagaimana ketentuan rental kendaraan — dengan atau tanpa pengemudi?',
            'a' => 'Kami menyediakan mobil operasional, pickup, dan truk dengan maupun tanpa pengemudi. Durasi sewa fleksibel dari harian hingga bulanan sesuai kontrak; ketentuan penggunaan, jangkauan rute, dan penanggungan disepakati tertulis di awal agar tidak ada kejutan.',
        ],
        [
            'q' => 'Wilayah layanan pengiriman dan distribusi di mana saja?',
            'a' => 'Basis operasional kami di Bandung, Jawa Barat. Distribusi rutin menjangkau kawasan Bandung Raya dan kota-kota Jawa Barat; pengiriman ke wilayah lain di Indonesia dapat diatur sesuai kesepakatan, termasuk melalui mitra logistik yang terintegrasi dengan jadwal Anda.',
        ],
        [
            'q' => 'Bagaimana cara meminta penawaran harga?',
            'a' => 'Kirim daftar kebutuhan Anda melalui formulir di halaman ini atau kontak yang tersedia. Tim kami merespons maksimal 1×24 jam kerja dengan pertanyaan klarifikasi bila diperlukan, lalu quotation resmi mengikuti. Konsultasi kebutuhan awal tidak dikenakan biaya.',
        ],
    ],

    // ── Footer credits (WAJIB — jangan dihapus) ──────────────────────────
    'credits' => [
        ['label' => 'Konsultan Perizinan', 'name' => 'Gugun Gunara — Top Konsultan',             'url' => 'https://topkonsultan.web.id',      'domain' => 'topkonsultan.web.id'],
        ['label' => 'Perizinan by',        'name' => 'Pusat Perizinan',                          'url' => 'https://www.pusatperizinan.com',   'domain' => 'pusatperizinan.com'],
        ['label' => 'Design by',           'name' => 'digiman.id (PT Digital Bisnis Manajemen)', 'url' => 'https://digiman.id',               'domain' => 'digiman.id'],
        ['label' => 'Hosting by',          'name' => 'juraganwebsite.web.id',                    'url' => 'https://juraganwebsite.web.id',    'domain' => 'juraganwebsite.web.id'],
    ],

    // ── Keamanan form ────────────────────────────────────────────────────
    'form' => [
        'notify'      => true,   // kirim notifikasi email jika 'contact.email' terisi
        'store'       => true,   // simpan pesan ke storage/ sebagai cadangan
        'autoreply'   => true,   // balasan otomatis ke pengunjung yang mengisi email (bukti terima)
        'max_per_ip'  => 5,      // maksimal pesan per jam per IP
    ],

    // ── Pusat Unduhan (lead magnet — materi gratis tanpa registrasi) ─────
    'downloads' => [
        [
            'badge' => 'Starter Kit · Gratis',
            'judul' => 'Checklist Pengadaan 12 Poin',
            'desc'  => 'Panduan 1 halaman untuk tim pengadaan instansi & korporasi: dari anggaran dan spesifikasi hingga QC, arsip dokumen, dan evaluasi vendor. Lengkap dengan kolom centang.',
            'file'  => 'assets/unduh/Checklist-Pengadaan-12-Poin-NMN.pdf',
        ],
        [
            'badge' => 'Brosur · 4 Lembar',
            'judul' => 'Brosur Lengkap NMN',
            'desc'  => 'Kapabilitas lengkap dalam satu PDF: pengadaan ATK & perlengkapan kantor, peralatan teknik & safety, konveksi & seragam, serta angkutan barang & rental.',
            'file'  => 'assets/unduh/Brosur-Lengkap-NMN-Corporation.pdf',
        ],
    ],
];
