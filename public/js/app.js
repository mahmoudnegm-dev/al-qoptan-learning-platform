/* ==========================================================================
   منصة القبطان — UI behaviour (no dependencies)
   ========================================================================== */
(function () {
  'use strict';

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.documentElement.classList.add('js');

  /* ---------- header state ---------- */
  var head = document.querySelector('.site-head');
  function onScroll() {
    if (!head) return;
    head.classList.toggle('is-stuck', window.scrollY > 12);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- mobile drawer ---------- */
  var drawer = document.getElementById('drawer');
  var scrim = document.getElementById('scrim');
  var burger = document.getElementById('burger');
  var drawerClose = document.getElementById('drawerClose');

  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (scrim) scrim.classList.toggle('is-open', open);
    if (burger) burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
  }
  if (burger) burger.addEventListener('click', function () { setDrawer(true); });
  if (drawerClose) drawerClose.addEventListener('click', function () { setDrawer(false); });
  if (scrim) scrim.addEventListener('click', function () { setDrawer(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { setDrawer(false); closeDrops(); }
  });
  if (drawer) drawer.querySelectorAll('a').forEach(function (a) {
    a.addEventListener('click', function () { setDrawer(false); });
  });

  /* ---------- nav dropdown ---------- */
  var items = Array.prototype.slice.call(document.querySelectorAll('.nav-item'));
  function closeDrops(except) {
    items.forEach(function (item) {
      if (item !== except) {
        item.classList.remove('is-open');
        var b = item.querySelector('button');
        if (b) b.setAttribute('aria-expanded', 'false');
      }
    });
  }
  items.forEach(function (item) {
    var btn = item.querySelector('button');
    if (!btn) return;
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = !item.classList.contains('is-open');
      closeDrops(item);
      item.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    item.addEventListener('mouseenter', function () {
      if (window.innerWidth < 1024) return;
      closeDrops(item);
      item.classList.add('is-open');
      btn.setAttribute('aria-expanded', 'true');
    });
    item.addEventListener('mouseleave', function () {
      if (window.innerWidth < 1024) return;
      item.classList.remove('is-open');
      btn.setAttribute('aria-expanded', 'false');
    });
  });
  document.addEventListener('click', function () { closeDrops(); });

  /* ---------- dashboard sidebar (mobile) ---------- */
  var sideToggle = document.querySelector('[data-side-toggle]');
  var side = document.querySelector('.side');
  if (sideToggle && side) {
    sideToggle.addEventListener('click', function () {
      side.classList.toggle('is-open');
      if (scrim) scrim.classList.toggle('is-open', side.classList.contains('is-open'));
    });
  }
  if (scrim && side) {
    scrim.addEventListener('click', function () { side.classList.remove('is-open'); });
  }

  /* ---------- lazy YouTube player ---------- */
  document.querySelectorAll('[data-video]').forEach(function (frame) {
    var trigger = frame.querySelector('[data-video-play]');
    if (!trigger) return;
    trigger.addEventListener('click', function () {
      var id = frame.getAttribute('data-video');
      var iframe = document.createElement('iframe');
      iframe.src = 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0&modestbranding=1';
      iframe.title = frame.getAttribute('data-video-title') || 'فيديو';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;
      iframe.setAttribute('loading', 'lazy');
      frame.innerHTML = '';
      frame.appendChild(iframe);
    });
  });

  /* ---------- animated counters ---------- */
  var counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    var run = function (el) {
      var target = parseInt(el.getAttribute('data-count'), 10) || 0;
      var suffix = el.getAttribute('data-suffix') || '';
      if (reduce) { el.textContent = target + suffix; return; }
      var start = null;
      function step(ts) {
        if (!start) start = ts;
        var p = Math.min((ts - start) / 1300, 1);
        el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))) + suffix;
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          run(entry.target);
          io.unobserve(entry.target);
        });
      }, { threshold: 0.35 });
      counters.forEach(function (c) { io.observe(c); });
    } else {
      counters.forEach(run);
    }
  }

  /* ---------- progress bars ---------- */
  function fillProgress(scope) {
    (scope || document).querySelectorAll('[data-progress]').forEach(function (bar) {
      var v = Math.max(0, Math.min(100, parseInt(bar.getAttribute('data-progress'), 10) || 0));
      if (bar.dataset.filled === '1') return;
      bar.dataset.filled = '1';
      if (reduce) { bar.style.width = v + '%'; return; }
      setTimeout(function () { bar.style.width = v + '%'; }, 120);
    });
  }
  fillProgress();

  /* ---------- reveal fallback (GSAP may replace it) ---------- */
  var reveals = document.querySelectorAll('[data-reveal]');
  if (reveals.length && !window.gsap && 'IntersectionObserver' in window && !reduce) {
    var rio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-in');
        rio.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px' });
    reveals.forEach(function (el) { rio.observe(el); });
  } else if (reveals.length && (reduce || !('IntersectionObserver' in window))) {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---------- toasts ---------- */
  document.querySelectorAll('.toast').forEach(function (toast) {
    setTimeout(function () {
      toast.classList.add('is-out');
      setTimeout(function () { toast.remove(); }, 450);
    }, 5200);
  });

  /* ---------- form submit feedback ---------- */
  document.querySelectorAll('form[data-loading]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.classList.contains('is-loading')) btn.classList.add('is-loading');
    });
  });

  /* ---------- confirm ---------- */
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  /* ---------- page transition bar ---------- */
  var loader = document.createElement('div');
  loader.className = 'page-loader';
  document.body.appendChild(loader);
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a) return;
    var href = a.getAttribute('href') || '';
    if (a.target === '_blank' || a.hasAttribute('download')) return;
    if (!href || href.charAt(0) === '#' || href.indexOf('mailto:') === 0 || href.indexOf('tel:') === 0) return;
    if (a.host && a.host !== window.location.host) return;
    loader.classList.add('is-on');
  });
  window.addEventListener('pageshow', function () { loader.classList.remove('is-on'); });

  /* ---------- quiz timer ---------- */
  var quizTimer = document.querySelector('[data-quiz-timer]');
  if (quizTimer) {
    var minutes = parseFloat(quizTimer.getAttribute('data-quiz-timer')) || 10;
    var left = minutes * 60;
    var label = quizTimer.querySelector('[data-quiz-left]');
    var form = document.getElementById('quiz-form');
    var tick = setInterval(function () {
      left--;
      if (left <= 0) {
        clearInterval(tick);
        if (form) form.requestSubmit();
        return;
      }
      if (label) {
        var m = Math.floor(left / 60), s = left % 60;
        label.textContent = m + ':' + (s < 10 ? '0' : '') + s;
        if (left < 60) label.style.color = 'var(--rose)';
      }
    }, 1000);
  }

  /* ---------- lesson player: remember the position ---------- */
  var holder = document.getElementById('lesson-player');
  if (holder && holder.dataset.lessonId) {
    var lessonId = holder.dataset.lessonId;
    var startAt = parseInt(holder.dataset.start || '0', 10) || 0;
    var ytId = holder.dataset.youtube || '';
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var player = null;

    var save = function (seconds) {
      if (!csrf || seconds < 3) return;
      fetch('/lessons/' + lessonId + '/progress', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        body: JSON.stringify({ position: Math.round(seconds) }),
        keepalive: true
      }).catch(function () {});
    };

    if (ytId && !reduce) {
      var tag = document.createElement('script');
      tag.src = 'https://www.youtube.com/iframe_api';
      document.head.appendChild(tag);
      window.onYouTubeIframeAPIReady = function () {
        player = new YT.Player('yt-player', {
          videoId: ytId,
          playerVars: { start: startAt, rel: 0, modestbranding: 1, playsinline: 1 },
          events: {
            onStateChange: function (e) {
              if (e.data === 2 || e.data === 0) save(player.getCurrentTime());
            }
          }
        });
        setInterval(function () {
          if (player && player.getCurrentTime && player.getPlayerState && player.getPlayerState() === 1) {
            save(player.getCurrentTime());
          }
        }, 20000);
      };
    }
  }
})();
