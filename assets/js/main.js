/* ═══════════════════════════════════════════════════════════
   NMN CORPORATION — Interaksi Ringan (vanilla JS, ~9KB)
   Semua animasi GPU-friendly; hormati prefers-reduced-motion
   ═══════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ── Preloader ─────────────────────────────────────────── */
  var preloader = $('#preloader');
  if (preloader) {
    if (reduceMotion) { preloader.classList.add('done'); }
    else {
      var hidePre = function () { requestAnimationFrame(function () { preloader.classList.add('done'); }); };
      if (document.readyState === 'complete') { hidePre(); }
      else { window.addEventListener('load', hidePre); setTimeout(hidePre, 1600); }
    }
  }

  /* ── Progress bar + nav state + toTop ──────────────────── */
  var progress = $('#progress');
  var nav = $('#topbar');
  var toTop = $('#toTop');
  var ticking = false;

  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      var st = window.scrollY || document.documentElement.scrollTop;
      var h = document.documentElement.scrollHeight - window.innerHeight;
      if (progress) progress.style.width = (h > 0 ? (st / h) * 100 : 0) + '%';
      if (nav) nav.classList.toggle('scrolled', st > 24);
      if (toTop) toTop.classList.toggle('show', st > 600);
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (toTop) toTop.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
  });

  /* ── Widget WhatsApp mengambang ────────────────────────── */
  var waWidget = $('#waWidget');
  if (waWidget) {
    var waBtn = $('#waBtn');
    var waPanel = $('#waPanel');
    var waClose = $('#waClose');
    var waSet = function (open) {
      waWidget.setAttribute('data-open', open ? 'true' : 'false');
      if (waBtn) waBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (waPanel) waPanel.hidden = !open;
    };
    if (waBtn) waBtn.addEventListener('click', function () {
      waSet(waWidget.getAttribute('data-open') !== 'true');
    });
    if (waClose) waClose.addEventListener('click', function () { waSet(false); });
    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape') waSet(false);
    });
    document.addEventListener('click', function (ev) {
      if (!waWidget.contains(ev.target)) waSet(false);
    });
  }

  /* ── A/B test hero CTA (roadmap Langkah 24) ─────────────
     Varian A (kontrol): Minta Penawaran / Jelajahi Pilar Bisnis
     Varian B         : Konsultasi Gratis Hari Ini / Unduh Starter Kit (#unduhan)
     Penugasan 50:50, tersimpan di localStorage agar konsisten per pengunjung;
     varian tercatat di data-hero-variant pada .hero (siap dibaca analytics). */
  var heroSec = document.querySelector('.hero');
  var heroCta = document.querySelector('.hero__cta');
  if (heroSec && heroCta) {
    var abKey = 'nmn_ab_hero';
    var abVariant = null;
    try { abVariant = localStorage.getItem(abKey); } catch (e) {}
    if (abVariant !== 'A' && abVariant !== 'B') {
      abVariant = Math.random() < 0.5 ? 'A' : 'B';
      try { localStorage.setItem(abKey, abVariant); } catch (e) {}
    }
    if (abVariant === 'B') {
      var abBtn1 = heroCta.querySelector('.btn--gold');
      var abBtn2 = heroCta.querySelector('.btn--ghost');
      if (abBtn1 && abBtn1.childNodes[0]) abBtn1.childNodes[0].nodeValue = 'Konsultasi Gratis Hari Ini ';
      if (abBtn2) {
        abBtn2.setAttribute('href', '#unduhan');
        abBtn2.textContent = 'Unduh Starter Kit \u2193';
      }
    }
    heroSec.setAttribute('data-hero-variant', abVariant);
  }

  /* ── Menu mobile ───────────────────────────────────────── */
  var burger = $('#navBurger');
  var links = $('#navLinks');
  if (burger && links) {
    burger.addEventListener('click', function () {
      var open = links.classList.toggle('open');
      burger.classList.toggle('open', open);
      document.body.classList.toggle('menu-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    $$('a', links).forEach(function (a) {
      a.addEventListener('click', function () {
        links.classList.remove('open');
        burger.classList.remove('open');
        document.body.classList.remove('menu-open');
        burger.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ── Reveal on scroll ──────────────────────────────────── */
  var revealEls = $$('[data-reveal]');
  if (revealEls.length) {
    if ('IntersectionObserver' in window && !reduceMotion) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) {
            en.target.classList.add('revealed');
            io.unobserve(en.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      revealEls.forEach(function (el) { io.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('revealed'); });
    }
  }

  /* ── Counter statistik ─────────────────────────────────── */
  var counters = $$('.counter');
  if (counters.length) {
    var animateCounter = function (el) {
      var target = parseInt(el.getAttribute('data-target') || '0', 10);
      if (reduceMotion || isNaN(target)) { el.textContent = String(target); return; }
      var dur = 1400, start = null;
      var step = function (ts) {
        if (!start) start = ts;
        var p = Math.min((ts - start) / dur, 1);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = String(Math.round(eased * target));
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
      var cio = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { animateCounter(en.target); cio.unobserve(en.target); }
        });
      }, { threshold: 0.5 });
      counters.forEach(function (el) { cio.observe(el); });
    } else {
      counters.forEach(animateCounter);
    }
  }

  /* ── Rotator kata di hero ──────────────────────────────── */
  var rotator = $('.rotator');
  if (rotator && !reduceMotion) {
    try {
      var words = JSON.parse(rotator.getAttribute('data-words') || '[]');
      if (words.length > 1) {
        var idx = 0;
        setInterval(function () {
          idx = (idx + 1) % words.length;
          var span = $('.rotator__word', rotator);
          if (!span) return;
          span.style.opacity = '0';
          span.style.transform = 'translateY(-8px)';
          setTimeout(function () {
            span.textContent = words[idx];
            span.style.transition = 'none';
            span.style.transform = 'translateY(8px)';
            void span.offsetWidth;
            span.style.transition = '';
            span.style.opacity = '';
            span.style.transform = '';
          }, 180);
        }, 2600);
      }
    } catch (e) { /* data-words rusak: abaikan */ }
  }

  /* ── Tilt 3D pada kartu ────────────────────────────────── */
  if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
    $$('[data-tilt]').forEach(function (card) {
      var raf = null, mx = 0, my = 0;
      var apply = function () {
        card.style.transform = 'rotateX(' + my + 'deg) rotateY(' + mx + 'deg) translateZ(0)';
        raf = null;
      };
      card.addEventListener('pointermove', function (ev) {
        var r = card.getBoundingClientRect();
        mx = ((ev.clientX - r.left) / r.width - 0.5) * 7;
        my = ((ev.clientY - r.top) / r.height - 0.5) * -7;
        if (!raf) raf = requestAnimationFrame(apply);
      });
      card.addEventListener('pointerleave', function () {
        if (raf) { cancelAnimationFrame(raf); raf = null; }
        card.style.transform = '';
      });
    });
  }

  /* ── Partikel jaringan (canvas, sangat hemat) ──────────── */
  var canvas = $('#particles');
  if (canvas && canvas.getContext && !reduceMotion) {
    var ctx = canvas.getContext('2d');
    var nodes = [], rafId = null, dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    var mouse = { x: -9999, y: -9999 };
    var count = window.innerWidth < 640 ? 22 : 38;

    function resize() {
      canvas.width = canvas.offsetWidth * dpr;
      canvas.height = canvas.offsetHeight * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      var w = canvas.offsetWidth, h = canvas.offsetHeight;
      nodes = [];
      for (var i = 0; i < count; i++) {
        nodes.push({
          x: Math.random() * w, y: Math.random() * h,
          vx: (Math.random() - 0.5) * 0.35, vy: (Math.random() - 0.5) * 0.35,
          r: Math.random() * 1.6 + 0.6
        });
      }
    }

    function draw() {
      var w = canvas.offsetWidth, h = canvas.offsetHeight;
      ctx.clearRect(0, 0, w, h);
      var i, j, a, b, dx, dy, dist;
      for (i = 0; i < nodes.length; i++) {
        a = nodes[i];
        a.x += a.vx; a.y += a.vy;
        if (a.x < 0 || a.x > w) a.vx *= -1;
        if (a.y < 0 || a.y > h) a.vy *= -1;
        // reaksi terhadap kursor
        dx = a.x - mouse.x; dy = a.y - mouse.y;
        dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 110 && dist > 0.1) {
          a.x += (dx / dist) * 0.55;
          a.y += (dy / dist) * 0.55;
        }
        ctx.beginPath();
        ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(216,173,85,0.55)';
        ctx.fill();
        for (j = i + 1; j < nodes.length; j++) {
          b = nodes[j];
          dx = a.x - b.x; dy = a.y - b.y;
          dist = dx * dx + dy * dy;
          if (dist < 130 * 130) {
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.strokeStyle = 'rgba(216,173,85,' + (0.14 * (1 - dist / (130 * 130))) + ')';
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }
      }
      rafId = requestAnimationFrame(draw);
    }

    var resizeTimer;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(resize, 220);
    }, { passive: true });
    window.addEventListener('pointermove', function (ev) {
      mouse.x = ev.clientX; mouse.y = ev.clientY;
    }, { passive: true });
    window.addEventListener('pointerleave', function () { mouse.x = -9999; mouse.y = -9999; });
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) { if (rafId) { cancelAnimationFrame(rafId); rafId = null; } }
      else if (!rafId) { rafId = requestAnimationFrame(draw); }
    });

    resize();
    rafId = requestAnimationFrame(draw);

    /* v3: hentikan render saat canvas keluar dari viewport (hero tak terlihat)
       — IO + visibilitychange sudah cukup, canvas tak pernah menggambar sia-sia. */
    if ('IntersectionObserver' in window) {
      var pio = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) {
            if (!rafId) rafId = requestAnimationFrame(draw);
          } else if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
          }
        });
      }, { threshold: 0.01 });
      pio.observe(canvas);
    }
  }

  /* ── Form kontak: validasi ringan + auto-scroll status ─── */
  var form = $('#contactForm');
  if (form) {
    if (window.location.search.indexOf('status=') > -1 && $('#kontak')) {
      $('#kontak').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
    }
    form.addEventListener('submit', function (ev) {
      var required = $$('[required]', form), ok = true;
      required.forEach(function (f) {
        var bad = !f.value.trim();
        f.style.borderColor = bad ? 'rgba(235,111,111,.6)' : '';
        if (bad) ok = false;
      });
      var tel = form.querySelector('[name="telepon"]');
      if (tel && tel.value && !/^[+\d][\d\s\-\(\)]{6,}$/.test(tel.value.trim())) {
        tel.style.borderColor = 'rgba(235,111,111,.6)';
        ok = false;
      }
      if (!ok) { ev.preventDefault(); return; }
      var btn = $('#submitBtn');
      if (btn && !reduceMotion) {
        btn.disabled = true;
        btn.style.opacity = '0.75';
        btn.innerHTML = 'Mengirim…';
      }
    });
  }

  /* ═══════════════════════════════════════════════════════
     v3 — efek baru (semuanya hanya mengisi variabel CSS;
     animasi tetap dijalankan oleh stylesheet, bukan JS)
     ═══════════════════════════════════════════════════════ */

  /* ── Jeda semua animasi CSS saat tab tersembunyi ────────── */
  document.addEventListener('visibilitychange', function () {
    document.documentElement.classList.toggle('is-hidden', document.hidden);
  });

  if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
    /* ── Spotlight kartu: --mx/--my mengikuti kursor ──────── */
    $$('[data-tilt]').forEach(function (card) {
      card.addEventListener('pointermove', function (ev) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--mx', ((ev.clientX - r.left) / r.width * 100).toFixed(1) + '%');
        card.style.setProperty('--my', ((ev.clientY - r.top) / r.height * 100).toFixed(1) + '%');
      }, { passive: true });
    });

    /* ── Tombol magnetik (CTA emas): --mag-x/--mag-y ──────── */
    $$('.btn--gold').forEach(function (btn) {
      var raf = null, tx = 0, ty = 0;
      var apply = function () {
        btn.style.setProperty('--mag-x', tx.toFixed(1) + 'px');
        btn.style.setProperty('--mag-y', ty.toFixed(1) + 'px');
        raf = null;
      };
      btn.addEventListener('pointermove', function (ev) {
        var r = btn.getBoundingClientRect();
        var dx = ev.clientX - (r.left + r.width / 2);
        var dy = ev.clientY - (r.top + r.height / 2);
        tx = dx * 0.18; ty = dy * 0.22;              /* tarikan lembut */
        if (!raf) raf = requestAnimationFrame(apply);
      }, { passive: true });
      btn.addEventListener('pointerleave', function () {
        if (raf) { cancelAnimationFrame(raf); raf = null; }
        btn.style.setProperty('--mag-x', '0px');
        btn.style.setProperty('--mag-y', '0px');
      });
    });
  }
})();
