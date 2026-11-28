</main>

<!-- Footer -->
<footer class="footer">
  <div class="container footer__grid">

    <div class="footer__brand">
      <a class="nav__brand" href="#beranda">
        <img src="/assets/img/logo-chip.png" alt="Logo NMN Corporation" width="52" height="42" class="nav__logo" loading="lazy">
        <span class="nav__name">
          <strong>NMN</strong> Corporation
          <small><?= e(cfg('brand.legal')) ?></small>
        </span>
      </a>
      <p class="footer__tagline"><?= e(cfg('brand.tagline')) ?></p>
      <div class="footer__badges">
        <span class="badge">OSS-RBA</span>
        <span class="badge">AMDALNET</span>
        <span class="badge">GIS / SHP</span>
        <span class="badge">RTRW · RDTR</span>
      </div>
    </div>

    <div class="footer__col">
      <h4>Navigasi</h4>
      <ul>
        <?php foreach (cfg('nav', []) as $item): ?>
          <li><a href="<?= e($item['href'] ?? ('#' . $item['id'])) ?>"><?= e($item['label']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="portofolio.php">Portofolio</a></li>
        <li><a href="tim.php">Tim &amp; Keahlian</a></li>
      </ul>
    </div>

    <div class="footer__col">
      <h4>Head Office</h4>
      <address class="footer__addr">
        <?php foreach (cfg('contact.address_lines', []) as $line): ?>
          <span><?= e($line) ?></span>
        <?php endforeach; ?>
      </address>
      <?php if ($hours = cfg('contact.office_hours')): ?>
        <p class="footer__hours"><?= e($hours) ?></p>
      <?php endif; ?>
      <?php if (wa_link()): ?>
        <a class="footer__link" href="<?= e(wa_link()) ?>" rel="noopener" target="_blank">WhatsApp Kami ↗</a>
      <?php endif; ?>
      <?php if ($email = cfg('contact.email')): ?>
        <a class="footer__link" href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
      <?php endif; ?>
    </div>
  </div>

  <div class="container footer__credits" role="contentinfo">
    <div class="credits__row">
      <?php foreach (cfg('credits', []) as $c): ?>
        <span class="credit">
          <?= e($c['label']) ?>
          <a href="<?= e($c['url']) ?>" target="_blank" rel="noopener nofollow"><?= e($c['domain']) ?></a>
          <em><?= e($c['name']) ?></em>
        </span>
      <?php endforeach; ?>
    </div>
    <p class="footer__legal">
      &copy; <?= nmn_year() ?> <?= e(cfg('brand.legal')) ?> — <?= e(cfg('brand.name')) ?>. Seluruh hak cipta dilindungi.
      Dilindungi undang-undang; dilarang menyalin materi situs tanpa izin tertulis.
    </p>
  </div>
</footer>

<button id="toTop" aria-label="Kembali ke atas" title="Kembali ke atas">↑</button>

<script src="<?= asset('/assets/js/main.js') ?>" defer></script>
</body>
</html>
