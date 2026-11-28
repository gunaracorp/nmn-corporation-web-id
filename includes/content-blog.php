<?php
/**
 * NMN CORPORATION — Konten Blog Edukasi (tanpa database)
 * Langkah 13 Roadmap: blog edukasi dengan artikel dasar.
 *
 * ▸ Fakta regulasi telah diverifikasi (per November 2025):
 *   - UU 6/2023 (Cipta Kerja) & PP 28/2025 (menggantikan PP 5/2021)
 *   - PP 22/2021 (SPPL / UKL-UPL / AMDAL & Persetujuan Lingkungan)
 * ▸ Menambah artikel: tambahkan satu elemen array baru di bawah —
 *   URL, sitemap, dan feed halaman blog menyesuaikan otomatis.
 */

declare(strict_types=1);

return [

    // ────────────────────────────────────────────────────────────────
    [
        'slug'     => 'cara-mengurus-nib-oss-rba',
        'title'    => 'Cara Mengurus NIB melalui OSS-RBA: Panduan Lengkap 2025',
        'desc'     => 'Langkah demi langkah mengurus Nomor Induk Berusaha (NIB) melalui OSS-RBA — mulai akun, pemilihan KBLI, hingga izin turunan berbasis risiko, sesuai PP 28/2025.',
        'date'     => '2026-11-05',
        'category' => 'Perizinan',
        'excerpt'  => 'NIB adalah tiket masuk legalitas usaha Anda. Panduan ini membedah alurnya di OSS-RBA berikut perubahan aturan terbaru — supaya berkas Anda tidak berhenti di tengah jalan.',
        'tags'     => ['NIB', 'OSS-RBA', 'PP 28/2025', 'KBLI', 'Legalitas'],
        'body'     => [
            ['p' => 'Nomor Induk Berusaha (NIB) adalah identitas resmi usaha Anda di sistem Online Single Submission berbasis Risiko (OSS-RBA) — sekaligus dokumen perizinan tunggal yang berlaku menggantikan sejumlah dokumen legalitas dasar. Tanpa NIB, usaha Anda sulit membuka rekening korporat, mengikuti tender, mengajukan kredit perbankan, bahkan mengurus perizinan lanjutan. Kabar baiknya: seluruh proses kini daring, gratis, dan dapat diselesaikan dalam hitungan hari bila data Anda sudah tertib.'],
            ['h2' => 'Payung hukum yang berlaku sekarang'],
            ['p' => 'Dasar regulasinya adalah **UU No. 6 Tahun 2023** (penetapan Perppu Cipta Kerja) yang menetapkan perizinan berusaha berbasis risiko. Penyelenggaraannya diatur dalam **PP No. 28 Tahun 2025** tentang Penyelenggaraan Perizinan Berusaha Berbasis Risiko — peraturan ini menggantikan PP No. 5 Tahun 2021 dan menyempurnakan sistem OSS, antara lain dengan mengintegrasikan subsistem KKPR (kesesuaian tata ruang), Persetujuan Lingkungan, serta PBG-SLF ke dalam satu ekosistem. Artinya: bila Anda pernah membaca panduan lama yang menyebut PP 5/2021, pastikan rujukan Anda diperbarui — sejumlah ketentuan teknisnya telah berubah.'],
            ['h2' => 'Prasyarat sebelum mulai'],
            ['ul' => [
                'Dokumen kepengurusan dan akta pendirian badan usaha (atau data diri untuk perorangan) yang sudah valid.',
                'Nik dan data pemilik/pengurus yang aktif di sistem administrasi populasi.',
                'Alamat usaha beserta titik koordinat lokasi — karena proses selanjutnya akan menautkan tata ruang.',
                'Rencana bidang usaha, agar pemilihan KBLI tidak asal pilih.',
            ]],
            ['h2' => 'Alur pengurusan NIB di OSS-RBA'],
            ['ol' => [
                '**Buat akun OSS.** Daftarkan badan usaha pada laman oss.go.id menggunakan data pemilik/pengurus dan email aktif.',
                '**Isi profil dan pilih KBLI.** Kode Baku Lapangan Usaha menentukan sektor, risiko, dan kewenangan penerbitan izin Anda. Salah pilih KBLI adalah penyebab penolakan paling umum.',
                '**Verifikasi kepenusahaan.** Pastikan instansi penanaman modal menyetujui profil usaha Anda sebelum berkas berjalan lebih jauh.',
                '**Terbitkan NIB.** Untuk kegiatan berisiko rendah, NIB sudah menjadi legalitas final — Anda dapat langsung beroperasi.',
                '**Rampungkan izin/persetujuan turunan** untuk kegiatan berisiko menengah atau besar: persyaratan dasar, KKPR, Persetujuan Lingkungan, dan izin sektoral sesuai hasil analisis risiko KBLI Anda.',
            ]],
            ['h2' => 'Kesalahan yang paling sering menunda NIB'],
            ['ul' => [
                'KBLI dipilih menyesuaikan "yang mudah", bukan kegiatan usaha yang sesungguhnya — akibatnya izin turunan tidak konsisten.',
                'Koordinat lokasi tidak presisi, sehingga konfirmasi KKPR meleset dari status tata ruang yang sebenarnya.',
                'Data akta usai direvisi tetapi belum diperbarui di OSS — profil dan dokumen menjadi tidak sinkron.',
                'Perusahaan menganggap NIB berarti selesai, padahal sektor usahanya menuntut persetujuan lanjutan sebelum beroperasi.',
            ]],
            ['h2' => 'Kapan sebaiknya memakai jasa konsultan?'],
            ['p' => 'Bila kegiatan Anda sederhana dan berisiko rendah, pengurusan mandiri masuk akal. Namun begitu usaha Anda menyentuh pabrikasi, gudang, pertambangan, atau kegiatan dengan dampak lingkungan, jalurnya bercabang: tata ruang, dokumen lingkungan, berkas teknis, hingga pemetaan. Kesalahan di satu titik menunda seluruh rencana investasi. Konsultan berpengalaman bekerja paralel — memverifikasi tata ruang, menyusun dokumen, dan mengawal pengajuan sekaligus — sehingga waktu tunggu Anda jauh lebih pendek.'],
            ['note' => 'Artikel ini bersifat informasi umum per November 2025 dan bukan nasihat hukum. Regulasi dapat berubah; konsultasikan kondisi spesifik usaha Anda sebelum mengajukan.'],
        ],
    ],

    // ────────────────────────────────────────────────────────────────
    [
        'slug'     => 'perbedaan-sppl-ukl-upl-amdal',
        'title'    => 'SPPL, UKL-UPL, atau AMDAL? Menentukan Dokumen Lingkungan yang Wajib',
        'desc'     => 'Perbedaan SPPL, UKL-UPL, dan AMDAL berdasarkan tingkat risiko kegiatan sesuai PP 22/2021, serta kapan Persetujuan Lingkungan menjadi prasyarat perizinan berusaha Anda.',
        'date'     => '2026-11-12',
        'category' => 'Lingkungan',
        'excerpt'  => 'Tiga dokumen, satu tujuan: memastikan kegiatan usaha Anda terkelola secara lingkungan. Mana yang menjadi kewajiban Anda? Jawabannya ada pada tingkat risiko kegiatan — bukan pada besarnya gedung.',
        'tags'     => ['SPPL', 'UKL-UPL', 'AMDAL', 'PP 22/2021', 'Persetujuan Lingkungan'],
        'body'     => [
            ['p' => 'Pertanyaan ini muncul di hampir setiap konsultasi awal: "Proyek saya perlu SPPL, UKL-UPL, atau AMDAL?" Banyak pelaku usaha mengira penentuannya pada luas bangunan atau nilai investasi. Kenyataannya, dasar hukum menggunakannya pada satu kata: **risiko**. Kegiatan yang menurut analisis berisiko besar wajib AMDAL; berisiko menengah wajib UKL-UPL; berisiko rendah cukup SPPL. Ketiganya diatur dalam **PP No. 22 Tahun 2021** tentang Penyelenggaraan Perlindungan dan Pengelolaan Lingkungan Hidup, di bawah payung UU No. 6 Tahun 2023.'],
            ['h2' => 'Tiga jalur dalam satu tabel'],
            ['table' => [
                'head' => ['Dokumen', 'Tingkat Risiko', 'Bentuk', 'Ditujukan untuk'],
                'rows' => [
                    ['SPPL', 'Rendah', 'Pernyataan mandiri', 'Pernyataan kesanggupan penanggung jawab usaha untuk mengelola dan memantau lingkungan di sekitar kegiatannya.'],
                    ['UKL-UPL', 'Menengah', 'Dokumen pengelolaan & pemantauan', 'Rencana Upaya Pengelolaan dan Upaya Pemantauan Lingkungan Hidup yang menguraikan dampak serta cara mengendalikannya.'],
                    ['AMDAL', 'Besar', 'Kajian mendalam bertahap', 'Kajian dampak lingkungan mendalam (kerangka acuan, ANDAL, RKL-RPL) oleh tim ahli — untuk kegiatan berdampak besar.'],
                ],
            ]],
            ['h2' => 'Persetujuan Lingkungan: keluaran yang sesungguhnya'],
            ['p' => 'SPPL, UKL-UPL, maupun AMDAL pada akhirnya bermuara ke satu dokumen yang sama: **Persetujuan Lingkungan**. Inilah dokumen yang menjadi prasyarat perizinan berusaha Anda pada OSS — tanpa persetujuan ini, izin operasional kegiatan Anda tidak dapat diterbitkan. Bagi kegiatan yang memerlukan pengesahan dokumen, Deliberasi Hasil (DELH/DPLH) dipersamakan sebagai Persetujuan Lingkungan sesuai ketentuan PP 22/2021.'],
            ['h2' => 'Tanda-tanda kegiatan Anda berpotensi wajib AMDAL'],
            ['ul' => [
                'Kegiatan berada di kawasan yang ditetapkan berisiko — misalnya dekat kawasan lindung, pesisir, atau sumber air strategis.',
                'Sektor usaha tergolong padat proses: industri pengolahan, pertambangan, energi, infrastruktur besar.',
                'Kegiatan mengubah bentang alam secara signifikan: reklamasi, penimbunan, penebangan areal luas.',
                'Kegiatan masuk daftar jenis usaha yang wajib memiliki Persetujuan Lingkungan berdasarkan ketentuan menteri yang mengatur lingkungan hidup.',
            ]],
            ['h2' => 'Mengapa penentuan jalur sejak awal itu penting'],
            ['p' => 'Berkas yang disusun pada jalur yang keliru harus dimulai dari nol — biaya konsultansi, waktu, bahkan desain proyek bisa terbuang. Sebaliknya, penentuan jalur yang tepat sejak hari pertama membuat dokumen Anda tersusun sekali dan langsung tepat sasaran. Verifikasi awal yang kami lakukan memeriksa: jenis kegiatan menurut KBLI, lokasi dan status tata ruangnya, indikasi dampak, lalu memetakan jalur dokumen yang paling hemat waktu tanpa melanggar kaidah.'],
            ['h2' => 'Peran AMDALNET di dalam alur ini'],
            ['p' => 'Kegiatan yang menuntut kajian lingkungan diajukan melalui **AMDALNET** — sistem elektronik pengelolaan informasi persetujuan lingkungan di bawah kementerian yang membidangi lingkungan hidup. Semua dokumen, mulai dari kerangka acuan hingga RKL-RPL, diunggah ke sana dengan format baku; berkas teknis seperti peta dan shapefile tapak yang tidak mengikuti format akan tertahan pada tahap administrasi. Di titik inilah dukungan pemetaan dan pengarsipan digital menjadi penentu kecepatan proses Anda.'],
            ['note' => 'Informasi umum per November 2025, bukan nasihat hukum. Penetapan tingkat risiko bersifat teknis-administratif dan berlaku per kegiatan; silakan konsultasikan proyek Anda untuk penentuan jalur yang pasti.'],
        ],
    ],

    // ────────────────────────────────────────────────────────────────
    [
        'slug'     => 'kkpr-kesesuaian-tata-ruang-oss',
        'title'    => 'KKPR: Memastikan Lokasi Usaha Anda Sesuai Tata Ruang Sebelum Investasi',
        'desc'     => 'Mengenal Kesesuaian Kegiatan Pemanfaatan Ruang (KKPR) di OSS — RTRW, RDTR, konfirmasi koordinat, dan langkah yang benar bila lokasi belum diakomodasi rencana tata ruang.',
        'date'     => '2026-11-19',
        'category' => 'Tata Ruang',
        'excerpt'  => 'Lokasi terbaik bisa menjadi liabilitas bila status tata ruangnya tidak mendukung. Pelajari cara kerja KKPR agar keputusan sewa atau pembelian lahan Anda berdiri di atas data yang benar.',
        'tags'     => ['KKPR', 'RTRW', 'RDTR', 'Tata Ruang', 'OSS'],
        'body'     => [
            ['p' => 'Banyak pelaku usaha jatuh cinta pada sebuah lahan dahulu, baru kemudian mengecek perizinannya. Padahal urutan yang sehat justru sebaliknya: satu titik koordinat dapat menentukan apakah rencana gudang, pabrik, atau ruko Anda sah untuk berdiri di lokasi tersebut. Instrumen yang menjadi penentu itu bernama **KKPR — Kesesuaian Kegiatan Pemanfaatan Ruang**, kini terselip di dalam ekosistem OSS sebagai salah satu subsistem perizinan berusaha berbasis risiko.'],
            ['h2' => 'RTRW dan RDTR: dua peta yang wajib Anda pahami'],
            ['p' => 'Tata ruang Indonesia bekerja berjenjang. **RTRW** (Rencana Tata Ruang Wilayah) memetakan arah pemanfaatan ruang pada skala kabupaten/kota — membedakan kawasan lindung dan kawasan budidaya. Di bawahnya, **RDTR** (Rencana Detail Tata Ruang) memerinci zona hingga tingkat parsel: di zona apa kegiatan perdagangan, industri, atau permukiman diizinkan. Kegiatan usaha Anda diukur terhadap kedua dokumen itu; kesesuaian dengan RDTR yang berlaku umumnya membuat jalur perizinan Anda jauh lebih ramping.'],
            ['h2' => 'Bagaimana KKPR bekerja di OSS'],
            ['ol' => [
                '**Tetapkan titik koordinat tapak** — presisi, sesuai sistem proyeksi yang berlaku, bukan perkiraan dari aplikasi peta seadanya.',
                '**Ajukan konfirmasi KKPR** melalui subsistem OSS; sistem akan menguji titik Anda terhadap RDTR/RTRW yang berlaku di wilayah tersebut.',
                '**Terima hasil konfirmasi** berupa pernyataan kesesuaian kegiatan pemanfaatan ruang untuk kegiatan berisiko rendah, atau persetujuan/kajian lebih lanjut untuk kegiatan di zona dengan persyaratan khusus.',
                '**Gunakan dokumen itu sebagai prasyarat** bagi persetujuan lingkungan dan perizinan berusaha berikutnya.',
            ]],
            ['h2' => 'Bila lokasi belum diakomodasi rencana tata ruang'],
            ['p' => 'Hasil konfirmasi yang tidak sesuai bukanlah akhir dunia — tetapi ia mengubah jalannya permainan. Kegiatan yang belum diakomodasi rencana tata ruang dapat menempuh mekanisme penilaian kesesuaian kegiatan pemanfaatan ruang, dengan melampirkan kajian dan peta referensi yang memenuhi syarat teknis. Proses ini menuntut ketelitian administratif lebih; karena itu kami selalu menyarankan verifikasi tata ruang **sebelum** transaksi lahan ditandatangani, bukan sesudahnya.'],
            ['h2' => 'Daftar periksa sebelum Anda berkomitmen pada sebuah lokasi'],
            ['ul' => [
                'Ambil koordinat tapak dari titik yang benar — sudut lahan, bukan titik jalan di depannya.',
                'Cek status penggunaan ruang menurut RDTR/RTRW yang berlaku, termasuk usulan perubahannya.',
                'Periksa apakah lokasi masuk kawasan rawan bencana, sempadan sungai, atau kawasan lindung lainnya.',
                'Pastikan akses, utilitas, dan batas lahan konsisten dengan kebutuhan kegiatan Anda.',
                'Simpan semua hasil konfirmasi sebagai lampiran arsip perizinan Anda.',
            ]],
            ['note' => 'Informasi umum per November 2025, bukan nasihat hukum. Ketentuan tata ruang berbeda antarwilayah karena ditetapkan oleh pemerintah daerah masing-masing.'],
        ],
    ],

    // ────────────────────────────────────────────────────────────────
    [
        'slug'     => 'amdalnet-format-shapefile-peta',
        'title'    => 'AMDALNET Tanpa Drama: Menyiapkan Shapefile & Peta yang Lolos Verifikasi',
        'desc'     => 'Panduan teknis menyiapkan berkas peta dan shapefile tapak proyek untuk AMDALNET — komponen wajib, sistem proyeksi WGS 84, atribut, dan kesalahan format yang paling sering menolak berkas.',
        'date'     => '2026-11-26',
        'category' => 'AMDALNET & GIS',
        'excerpt'  => 'Berkas dokumen yang bagus pun bisa tertahan bila lampiran pemetaannya tidak mengikuti format. Ini panduan teknis singkat agar shapefile dan peta Anda lolos verifikasi pada pengunggahan pertama.',
        'tags'     => ['AMDALNET', 'Shapefile', 'WGS 84', 'GIS', 'Peta'],
        'body'     => [
            ['p' => 'Pengalaman berulang di lapangan menunjukkan pola yang sama: dokumen lingkungan yang substansinya mati dapat tertahan berhari-hari hanya karena lampiran pemetaannya tidak konsisten. AMDALNET menuntut berkas teknis dalam format baku — dan verifikasi administrasi pada platform tidak memaafkan shapefile yang sistem proyeksinya hilang atau poligon tapak yang tidak tertutup. Kabar baiknya, seluruh persoalan itu dapat dicegah dengan disiplin teknis sederhana.'],
            ['h2' => 'Anatomi shapefile yang benar'],
            ['p' => 'Shapefile bukan satu berkas tunggal, melainkan sekumpulan berkas yang bekerja bersama. Empat komponen ini wajib utuh dalam satu folder:',],
            ['ul' => [
                '**.shp** — geometri: titik, garis, atau poligon tapak proyek Anda.',
                '**.shx** — indeks geometri agar berkas terbaca cepat oleh perangkat lunak.',
                '**.dbf** — tabel atribut: identitas tapak, luas, jenis kegiatan, dan data pendukung lain.',
                '**.prj** — definisi sistem koordinat. Tanpa berkas ini, peta Anda muncul di lokasi yang salah — kesalahan paling sering kami temukan.',
            ]],
            ['p' => 'Gunakan **sistem proyeksi WGS 84** (EPSG:4326) kecuali instansi teknis di wilayah Anda menetapkan sistem lain, dan pastikan satu tapak diwakili satu fitur poligon yang tertutup sempurna — bukan garis, bukan titik, kecuali permohonan memang untuk titik koordinat.'],
            ['h2' => 'Atribut yang membuat berkas Anda terbaca manusia'],
            ['table' => [
                'head' => ['Atribut', 'Isi yang disarankan'],
                'rows' => [
                    ['nama_tapak', 'Nama kegiatan sesuai dokumen perizinan'],
                    ['luas_m2', 'Luas tapak dalam meter persegi (numerik)'],
                    ['kbl', 'KBLI utama kegiatan'],
                    ['kab_kota', 'Wilayah administratif lokasi'],
                    ['ket', 'Keterangan singkat fungsi tapak'],
                ],
            ]],
            ['h2' => 'Kesalahan format yang paling sering kami perbaiki'],
            ['ul' => [
                'Tapak digambar di atas basemap tanpa pengukuran — koordinat bergeser ratusan meter dari lokasi sebenarnya.',
                'Poligon bercabang atau tidak tertutup (self-intersecting) sehingga verifikasi geometri gagal.',
                'Atribut hanya berisi nama, tanpa luas maupun identitas kegiatan.',
                'Peta lampiran tanpa elemen wajib: judul, skala, legenda, sumber data, dan indeks lokasi.',
                'Berkas dikompresi bertingkat atau dipecah beruntun sehingga strukturnya sulit ditelusuri di platform.',
            ]],
            ['h2' => 'Rutinitas verifikasi sebelum unggah'],
            ['p' => 'Sebelum berkas menyentuh AMDALNET, jalani pemeriksaan silang tiga lapis: **teknis** (geometri valid, proyeksi tercantum, atribut lengkap), **konsistensi** (luas shapefile cocok dengan dokumen, nama tapak identik di seluruh lampiran), dan **keterbacaan** (buka berkas di perangkat lain — bila peta tidak tampil benar di sana, berkas itu belum siap). Rutinitas singkat ini memangkas sebagian besar siklus perbaikan berkas di platform.'],
            ['p' => 'Bila tim internal Anda tidak punya tenaga GIS tetap, langkah paling efisien adalah menyerahkan penyiapan berkas teknis kepada pihak yang mengerjakannya setiap hari — format baku adalah pekerjaan repetitif, dan repetisi harusnya dikerjakan oleh sistem, bukan oleh kesabaran Anda.'],
            ['note' => 'Panduan teknis praktis dari pengalaman kerja lapangan; mengikuti persyaratan baku platform yang berlaku saat pengunggahan.'],
        ],
    ],
];
