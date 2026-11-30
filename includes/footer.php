</main>

<!-- Footer -->
<footer class="footer">
  <div class="container footer__grid">

    <div class="footer__brand">
      <a class="nav__brand" href="#beranda">
        <img src="<?= asset('/assets/img/logo-chip.png') ?>" alt="Logo PT. Naharani Mandala Niaga" width="52" height="27" class="nav__logo" loading="lazy">
        <span class="nav__name">
          <strong>Naharani Mandala Niaga</strong>
          <small>Pengadaan · Konveksi · Logistik</small>
        </span>
      </a>
      <p class="footer__tagline"><?= e(cfg('brand.tagline')) ?></p>
      <div class="footer__badges">
        <span class="badge">KBLI 2020</span>
        <span class="badge">Perdagangan Besar</span>
        <span class="badge">Konveksi &amp; Tekstil</span>
        <span class="badge">Transportasi</span>
      </div>
    </div>

    <div class="footer__col">
      <h4>Navigasi</h4>
      <ul>
        <?php foreach (cfg('nav', []) as $item): ?>
          <li><a href="<?= e($item['href'] ?? ('#' . $item['id'])) ?>"><?= e($item['label']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="/#legalitas">Ruang Lingkup KBLI</a></li>
        <li><a href="/#struktur-organisasi">Struktur Organisasi</a></li>
        <li><a href="/portofolio/">Portofolio</a></li>
        <li><a href="/tim/">Pimpinan &amp; Manajemen</a></li>
        <li><a href="/portal.php">Portal Klien</a></li>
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
      <?php foreach (cfg('contact.whatsapp_list', []) as $wa): ?>
        <a class="footer__link" href="https://wa.me/<?= e($wa['nomor']) ?>" rel="noopener" target="_blank">
          WhatsApp <?= e($wa['tampil']) ?> — <?= e($wa['label']) ?> ↗
        </a>
      <?php endforeach; ?>
      <?php foreach (cfg('contact.emails', []) as $em): ?>
        <a class="footer__link" href="mailto:<?= e($em['alamat']) ?>"><?= e($em['alamat']) ?></a>
      <?php endforeach; ?>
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
      &copy; <?= nmn_year() ?> <?= e(cfg('brand.legal')) ?>. Seluruh hak cipta dilindungi.
      Dilindungi undang-undang; dilarang menyalin materi situs tanpa izin tertulis.
    </p>
  </div>
</footer>

<!-- ── Widget WhatsApp mengambang (kontak langsung) ── -->
<?php $waListWidget = cfg('contact.whatsapp_list', []); ?>
<?php if ($waListWidget): ?>
  <?php $waPesan = rawurlencode('Halo PT. Naharani Mandala Niaga, saya ingin konsultasi kebutuhan pengadaan / konveksi / transportasi.'); ?>
  <div class="wa-widget" id="waWidget" data-open="false">
    <div class="wa-widget__panel" id="waPanel" hidden>
      <div class="wa-widget__head">
        <span class="wa-widget__head-title">Chat Langsung <strong>NMN</strong></span>
        <button class="wa-widget__close" id="waClose" type="button" aria-label="Tutup panel WhatsApp">&times;</button>
      </div>
      <?php foreach ($waListWidget as $wa): ?>
        <a class="wa-widget__item" href="https://wa.me/<?= e($wa['nomor']) ?>?text=<?= $waPesan ?>" target="_blank" rel="noopener">
          <span class="wa-widget__ava" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.246-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a11.6 11.6 0 0 1-8.213-3.574 11.6 11.6 0 0 1-3.574-8.213c0-3.23 1.26-6.268 3.55-8.556a11.6 11.6 0 0 1 8.24-3.55h.003c3.23 0 6.267 1.26 8.556 3.55a11.6 11.6 0 0 1 3.55 8.24c0 3.23-1.26 6.268-3.55 8.556a11.6 11.6 0 0 1-8.24 3.55h-.003zm-8.213-20.3a13.6 13.6 0 0 0-3.99 9.63c0 3.626 1.412 7.036 3.976 9.6l-.006.006.079.078a13.55 13.55 0 0 0 9.6 3.976h.004c3.626 0 7.036-1.412 9.6-3.976a13.6 13.6 0 0 0 3.976-9.6c0-3.626-1.412-7.036-3.976-9.6a13.55 13.55 0 0 0-9.6-3.976h-.004c-3.626 0-7.036 1.412-9.6 3.976z"/></svg>
          </span>
          <span class="wa-widget__who">
            <strong><?= e($wa['tampil']) ?></strong>
            <em><?= e($wa['label']) ?></em>
          </span>
          <span class="wa-widget__go" aria-hidden="true">Chat →</span>
        </a>
      <?php endforeach; ?>
      <p class="wa-widget__note"><?= e(cfg('contact.office_hours', '')) ?> · Respons maksimal 1×24 jam kerja</p>
    </div>
    <button class="wa-widget__btn" id="waBtn" type="button" aria-expanded="false" aria-controls="waPanel">
      <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.246-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a11.6 11.6 0 0 1-8.213-3.574 11.6 11.6 0 0 1-3.574-8.213c0-3.23 1.26-6.268 3.55-8.556a11.6 11.6 0 0 1 8.24-3.55h.003c3.23 0 6.267 1.26 8.556 3.55a11.6 11.6 0 0 1 3.55 8.24c0 3.23-1.26 6.268-3.55 8.556a11.6 11.6 0 0 1-8.24 3.55h-.003zm-8.213-20.3a13.6 13.6 0 0 0-3.99 9.63c0 3.626 1.412 7.036 3.976 9.6l-.006.006.079.078a13.55 13.55 0 0 0 9.6 3.976h.004c3.626 0 7.036-1.412 9.6-3.976a13.6 13.6 0 0 0 3.976-9.6c0-3.626-1.412-7.036-3.976-9.6a13.55 13.55 0 0 0-9.6-3.976h-.004c-3.626 0-7.036 1.412-9.6 3.976z"/></svg>
      <span class="wa-widget__label">Chat WhatsApp</span>
    </button>
  </div>
<?php endif; ?>

<button id="toTop" aria-label="Kembali ke atas" title="Kembali ke atas">↑</button>

<script src="<?= asset('/assets/js/main.js') ?>" defer></script>
</body>
</html>
