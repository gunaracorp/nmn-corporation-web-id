<?php
/**
 * NMN CORPORATION — Hero halaman sub (breadcrumb + judul + lead).
 * Variabel yang diharapkan:
 *   $crumbs    : array ['label'=>.., 'href'=>..(opsional utk terakhir)]  (opsional)
 *   $heroTitle : judul HTML (boleh berisi <span class="grad-text">)
 *   $heroLead  : lead paragraf (opsional)
 *   $baseUrl   : prefix URL situs (biasanya '')
 */
if (empty($heroTitle)) {
    return;
}
$crumbs = $crumbs ?? [];
?>
<section class="page-hero">
  <div class="container">
    <?php if ($crumbs): ?>
      <nav class="crumbs" aria-label="Breadcrumb" data-reveal>
        <?php $last = count($crumbs) - 1; ?>
        <?php foreach ($crumbs as $i => $c): ?>
          <?php if ($i < $last): ?>
            <a href="<?= e($c['href'] ?? '#') ?>"><?= e($c['label']) ?></a><span aria-hidden="true">/</span>
          <?php else: ?>
            <span class="crumbs__here" aria-current="page"><?= e($c['label']) ?></span>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
    <h1 class="page-hero__title" data-reveal><?= $heroTitle /* sengaja HTML: judul halaman sudah dikontrol internal */ ?></h1>
    <?php if (!empty($heroLead)): ?>
      <p class="page-hero__lead" data-reveal style="--d: 90ms"><?= e($heroLead) ?></p>
    <?php endif; ?>
  </div>
</section>
