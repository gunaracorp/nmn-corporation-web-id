<?php
/** NMN CORPORATION — Halaman 404 futuristik */
require __DIR__ . '/includes/functions.php';
http_response_code(404);

$pageTitle = '404 — Halaman Tidak Ditemukan | PT. Naharani Mandala Niaga';
$pageDesc  = 'Barang yang Anda cari tidak ada di rak kami — mari kembali ke katalog utama.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero hero--404">
  <div class="container" style="text-align:center">
    <div class="orbit-scene orbit-scene--small" aria-hidden="true">
      <div class="orbit orbit--1"></div>
      <div class="orbit--core-fallback">404</div>
    </div>
    <h1 class="grad-text" style="font-size:clamp(2.4rem,7vw,4.6rem)">Barang Tidak Ditemukan</h1>
    <p class="hero__lead" style="margin-inline:auto">
      Halaman ini berada di luar katalog kami — mirip item yang tidak masuk daftar pengadaan. 😄
      Mari kembali ke rak yang benar:
    </p>
    <div class="hero__cta" style="justify-content:center">
      <a class="btn btn--gold" href="/index.php">Kembali ke Beranda <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
