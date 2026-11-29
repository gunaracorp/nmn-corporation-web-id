<?php
/**
 * NMN CORPORATION — Halaman Artikel Blog (Langkah 13 Roadmap)
 * URL: /artikel/<slug>/ (v3.0.4) — SEO on-page, JSON-LD Article, prev/next, terkait.
 */

require dirname(__DIR__) . '/includes/functions.php';

$blog = require dirname(__DIR__) . '/includes/content-blog.php';
usort($blog, fn(array $a, array $b): int => strcmp($b['date'], $a['date']));

$slug = clean_text($_GET['slug'] ?? '', 80);
$idx  = null;
foreach ($blog as $i => $a) {
    if (hash_equals($a['slug'], $slug)) {
        $idx = $i;
        break;
    }
}

/** Konversi **teks** menjadi <strong> setelah di-escape. */
function bold_md(string $escaped): string
{
    return (string) preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $escaped);
}

if ($idx === null) {
    http_response_code(404);
    $baseUrl   = '';
    $pageTitle = 'Artikel Tidak Ditemukan — Blog PT. Naharani Mandala Niaga';
    $pageDesc  = 'Artikel yang Anda cari tidak tersedia atau telah dipindahkan.';
    require dirname(__DIR__) . '/includes/header.php';
    require dirname(__DIR__) . '/includes/page-hero.php';
    echo '<section class="section"><div class="container container--narrow"><div class="note-strip">';
    echo 'Artikel tidak ditemukan. Silakan pilih artikel lain pada halaman <a class="link-gold" href="/blog/">Blog &amp; Panduan</a>.';
    echo '</div></div></section>';
    require dirname(__DIR__) . '/includes/footer.php';
    return;
}

$a        = $blog[$idx];
$prev     = $blog[$idx + 1] ?? null; // lebih lama
$next     = $blog[$idx - 1] ?? null; // lebih baru
$terkait  = array_values(array_filter($blog, fn(array $x): bool => $x['slug'] !== $a['slug'] && $x['category'] === $a['category']));
$lainnya  = array_values(array_filter($blog, fn(array $x): bool => $x['slug'] !== $a['slug'] && $x['category'] !== $a['category']));
$terkait  = array_slice(array_merge($terkait, $lainnya), 0, 3);

$host     = 'https://' . ($_SERVER['HTTP_HOST'] ?? '');
$baseUrl  = '';
$pageTitle = $a['title'] . ' — Blog PT. Naharani Mandala Niaga';
$pageDesc  = $a['desc'];
$ogType    = 'article';
$articleDate     = $a['date'];
$articleCategory = $a['category'];
$jsonLd    = [
    [
        '@context' => 'https://schema.org',
        '@type'    => 'Article',
        'headline' => $a['title'],
        'description' => $a['desc'],
        'datePublished' => $a['date'],
        'dateModified'  => $a['date'],
        'inLanguage'    => 'id-ID',
        'keywords'      => implode(', ', $a['tags']),
        'author'        => ['@type' => 'Organization', 'name' => cfg('brand.legal', 'PT. Naharani Mandala Niaga')],
        'publisher'     => [
            '@type' => 'Organization',
            'name'  => cfg('brand.legal', 'PT. Naharani Mandala Niaga'),
            'logo'  => ['@type' => 'ImageObject', 'url' => $host . '/assets/img/logo-full.png'],
        ],
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $host . '/artikel/' . rawurlencode($a['slug']) . '/'],
        'image' => $host . '/assets/img/og-image.jpg',
    ],
    [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => $host . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $host . '/blog/'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $a['title']],
        ],
    ],
];

require dirname(__DIR__) . '/includes/header.php';

$crumbs = [
    ['label' => 'Beranda', 'href' => 'index.php'],
    ['label' => 'Blog',    'href' => 'blog.php'],
    ['label' => $a['category'], 'href' => 'blog.php?kat=' . rawurlencode($a['category'])],
];
$heroTitle = $a['title'];
$heroLead  = '';
require dirname(__DIR__) . '/includes/page-hero.php';
?>

<!-- ══════════════ ISI ARTIKEL ══════════════ -->
<section class="section section--tight">
  <div class="container container--narrow">
    <div class="article__meta">
      <span class="badge badge--gold"><?= e($a['category']) ?></span>
      <time datetime="<?= e($a['date']) ?>">Terbit <?= e(tgl_id($a['date'])) ?></time>
      <span>·</span>
      <span><?= e(minute_baca($a)) ?> menit baca</span>
    </div>

    <article class="prose">
      <?php foreach ($a['body'] as $block):
          if (isset($block['h2'])): ?>
            <h2><?= e($block['h2']) ?></h2>
        <?php elseif (isset($block['p'])): ?>
            <p><?= bold_md(e($block['p'])) ?></p>
        <?php elseif (isset($block['ul'])): ?>
            <ul><?php foreach ($block['ul'] as $li): ?><li><?= bold_md(e($li)) ?></li><?php endforeach; ?></ul>
        <?php elseif (isset($block['ol'])): ?>
            <ol class="prose__ol"><?php foreach ($block['ol'] as $li): ?><li><?= bold_md(e($li)) ?></li><?php endforeach; ?></ol>
        <?php elseif (isset($block['table'])): ?>
            <div class="table-wrap">
              <table>
                <thead><tr><?php foreach ($block['table']['head'] as $h): ?><th><?= e($h) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                  <?php foreach ($block['table']['rows'] as $row): ?>
                    <tr><?php foreach ($row as $cell): ?><td><?= bold_md(e($cell)) ?></td><?php endforeach; ?></tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
        <?php elseif (isset($block['note'])): ?>
            <aside class="prose__note"><?= e($block['note']) ?></aside>
        <?php endif;
      endforeach; ?>
    </article>

    <div class="prose__tags">
      <?php foreach ($a['tags'] as $t): ?>
        <span class="badge"><?= e($t) ?></span>
      <?php endforeach; ?>
    </div>

    <!-- CTA -->
    <aside class="prose__cta">
      <h3>Butuh partner untuk kebutuhan yang dibahas di artikel ini?</h3>
      <p>Ceritakan kebutuhan pengadaan, konveksi, atau transportasi Anda — konsultasi awal gratis, dan penawaran resmi mengikuti maksimal 1×24 jam kerja.</p>
      <a class="btn btn--gold" href="/#kontak">Konsultasi Gratis <span aria-hidden="true">→</span></a>
    </aside>

    <!-- Prev / Next -->
    <nav class="article__nav" aria-label="Navigasi artikel">
      <?php if ($prev): ?>
        <a class="article__navcard" href="/artikel/<?= rawurlencode($prev['slug']) ?>/">
          <span>← Artikel lebih lama</span><strong><?= e($prev['title']) ?></strong>
        </a>
      <?php else: ?><span class="article__navcard article__navcard--empty"></span><?php endif; ?>
      <?php if ($next): ?>
        <a class="article__navcard article__navcard--right" href="/artikel/<?= rawurlencode($next['slug']) ?>/">
          <span>Artikel lebih baru →</span><strong><?= e($next['title']) ?></strong>
        </a>
      <?php endif; ?>
    </nav>
  </div>
</section>

<!-- ══════════════ TERKAIT ══════════════ -->
<?php if ($terkait): ?>
<section class="section section--alt">
  <div class="container">
    <header class="section__head">
      <p class="eyebrow"><span class="eyebrow__dot"></span>Lanjutkan Membaca</p>
      <h2 class="section__title">Artikel <span class="grad-text">Terkait</span></h2>
    </header>
    <div class="cards cards--blog">
      <?php foreach ($terkait as $r): ?>
        <article class="card card--post">
          <div class="card__glow" aria-hidden="true"></div>
          <div class="card__meta">
            <span class="badge badge--gold"><?= e($r['category']) ?></span>
            <time datetime="<?= e($r['date']) ?>"><?= e(tgl_id($r['date'])) ?></time>
          </div>
          <h3 class="card__title"><a href="/artikel/<?= rawurlencode($r['slug']) ?>/"><?= e($r['title']) ?></a></h3>
          <p class="card__desc"><?= e($r['excerpt']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
