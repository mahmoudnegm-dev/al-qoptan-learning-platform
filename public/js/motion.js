/* ==========================================================================
   منصة القبطان — motion layer
   GSAP + ScrollTrigger + Lenis (vendored) + a Three.js hero globe.
   Everything degrades to a static, readable page when motion is reduced.
   ========================================================================== */
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* The CSS hides [data-reveal] only while the `js` flag is set. Drop it first so
   a failing library can never leave content invisible. */
document.documentElement.classList.remove('js');

const gsap = window.gsap;
const ScrollTrigger = window.ScrollTrigger;

if (gsap && ScrollTrigger && !reduce) {
  gsap.registerPlugin(ScrollTrigger);

  /* ---------- smooth scrolling ---------- */
  if (window.Lenis && !('ontouchstart' in window)) {
    const lenis = new window.Lenis({ lerp: 0.11, wheelMultiplier: 1, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('a[href^="#"]').forEach((a) => {
      a.addEventListener('click', (e) => {
        const id = a.getAttribute('href');
        if (!id || id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        lenis.scrollTo(target, { offset: -84, duration: 1.1 });
      });
    });
  }

  /* ---------- hero intro ---------- */
  const hero = document.querySelector('.hero');
  if (hero) {
    const title = hero.querySelector('h1');
    const splitWords = (root) => {
      Array.from(root.childNodes).forEach((node) => {
        if (node.nodeType === 3) {
          const text = node.textContent;
          if (!text.trim()) return;
          const frag = document.createDocumentFragment();
          text.split(/(\s+)/).forEach((part) => {
            if (!part.trim()) { frag.appendChild(document.createTextNode(part)); return; }
            const outer = document.createElement('span');
            outer.className = 'w';
            const inner = document.createElement('span');
            inner.className = 'wi';
            inner.textContent = part;
            outer.appendChild(inner);
            frag.appendChild(outer);
          });
          node.parentNode.replaceChild(frag, node);
        } else if (node.nodeType === 1 && !node.classList.contains('w')) {
          splitWords(node);
        }
      });
    };
    if (title && !title.dataset.split) {
      title.dataset.split = '1';
      splitWords(title);
    }

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    tl.from('.hero .eyebrow', { y: 14, autoAlpha: 0, duration: 0.6 })
      .from('.hero h1 .wi', { yPercent: 110, duration: 0.9, stagger: 0.055 }, '-=0.35')
      .from('.hero__sub', { y: 16, autoAlpha: 0, duration: 0.7 }, '-=0.6')
      .from('.hero__cta .btn', { y: 14, autoAlpha: 0, duration: 0.6, stagger: 0.08 }, '-=0.5')
      .from('.hero__badges .chip', { y: 10, autoAlpha: 0, duration: 0.5, stagger: 0.06 }, '-=0.45')
      .from('.hero__photo', { scale: 0.94, autoAlpha: 0, duration: 1.2 }, '-=1.1')
      .from('.hero__ring', { scale: 0.85, autoAlpha: 0, duration: 1.1 }, '-=1.0')
      .from('.float-card', { y: 18, autoAlpha: 0, duration: 0.7, stagger: 0.12 }, '-=0.7');

    /* parallax on the portrait while scrolling out of the hero */
    gsap.to('.hero__photo', {
      yPercent: 8,
      ease: 'none',
      scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true }
    });
    gsap.to('.hero__canvas', {
      yPercent: 12,
      ease: 'none',
      scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true }
    });
  }

  /* ---------- scroll reveals ---------- */
  const groups = new Map();
  document.querySelectorAll('[data-reveal]').forEach((el) => {
    const key = el.closest('[data-reveal-group]') || el.parentElement;
    if (!groups.has(key)) groups.set(key, []);
    groups.get(key).push(el);
  });

  groups.forEach((els, parent) => {
    gsap.from(els, {
      y: 26,
      autoAlpha: 0,
      duration: 0.75,
      ease: 'power2.out',
      stagger: 0.09,
      scrollTrigger: {
        trigger: parent,
        start: 'top 88%',
        once: true
      }
    });
  });

  /* ---------- image-first reveal for the card grids ---------- */
  document.querySelectorAll('.grade-card, .video-card').forEach((card) => {
    const media = card.querySelector('.grade-card__img, .video-poster');
    if (!media) return;
    const st = { trigger: card, start: 'top 88%', once: true };
    gsap.from(media, { clipPath: 'inset(0 0 100% 0)', duration: 0.95, ease: 'power3.out', scrollTrigger: st });
    const body = card.querySelector('.grade-card__body');
    if (body) {
      gsap.from(body.children, { y: 16, autoAlpha: 0, duration: 0.5, stagger: 0.06, delay: 0.28, scrollTrigger: st });
    }
  });

  /* ---------- counters already handled in app.js; animate stat cards ---------- */
  if (document.querySelector('.stats')) {
    gsap.from('.stat', {
      y: 18,
      autoAlpha: 0,
      duration: 0.6,
      stagger: 0.08,
      ease: 'power2.out',
      scrollTrigger: { trigger: '.stats', start: 'top 90%', once: true }
    });
  }

  /* ---------- subtle image parallax ---------- */
  document.querySelectorAll('[data-parallax]').forEach((el) => {
    const depth = parseFloat(el.getAttribute('data-parallax')) || 0.12;
    gsap.to(el, {
      yPercent: -depth * 100,
      ease: 'none',
      scrollTrigger: { trigger: el.closest('section') || el, start: 'top bottom', end: 'bottom top', scrub: true }
    });
  });

  /* ---------- progress bars grow when seen ---------- */
  document.querySelectorAll('[data-progress]').forEach((bar) => {
    ScrollTrigger.create({
      trigger: bar,
      start: 'top 95%',
      once: true,
      onEnter: () => {
        bar.style.width = Math.max(0, Math.min(100, parseInt(bar.getAttribute('data-progress'), 10) || 0)) + '%';
      }
    });
  });

  window.addEventListener('load', () => ScrollTrigger.refresh());
}

/* ---------- hero globe (Three.js, lazily imported) ---------- */
const stage = document.getElementById('globe-canvas');
if (stage) {
  const start = () => {
    import('/assets/lib/three.module.min.js')
      .then((THREE) => {
        let renderer;
        const canvasEl = document.createElement('canvas');
        stage.appendChild(canvasEl);
        try {
          renderer = new THREE.WebGLRenderer({ canvas: canvasEl, antialias: true, alpha: true });
        } catch (e) {
          stage.style.display = 'none';
          return;
        }
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
        camera.position.set(0, 0.15, 4.1);

        const group = new THREE.Group();
        scene.add(group);

        const globe = new THREE.Mesh(
          new THREE.SphereGeometry(1, 32, 22),
          new THREE.MeshBasicMaterial({ color: 0x3ee0e6, wireframe: true, transparent: true, opacity: 0.10 })
        );
        group.add(globe);

        const dots = new THREE.BufferGeometry();
        const count = 260;
        const pos = new Float32Array(count * 3);
        for (let i = 0; i < count; i++) {
          const t = Math.acos(1 - (2 * (i + 0.5)) / count);
          const p = Math.PI * (1 + Math.sqrt(5)) * i;
          const r = 1.005;
          pos[i * 3] = Math.sin(t) * Math.cos(p) * r;
          pos[i * 3 + 1] = Math.cos(t) * r;
          pos[i * 3 + 2] = Math.sin(t) * Math.sin(p) * r;
        }
        dots.setAttribute('position', new THREE.BufferAttribute(pos, 3));
        group.add(new THREE.Points(dots, new THREE.PointsMaterial({
          color: 0x9df0f4, size: 0.016, transparent: true, opacity: 0.6, sizeAttenuation: true
        })));

        const ring = new THREE.Mesh(
          new THREE.TorusGeometry(1.35, 0.004, 8, 120),
          new THREE.MeshBasicMaterial({ color: 0xf2c86b, transparent: true, opacity: 0.22 })
        );
        ring.rotation.x = Math.PI * 0.42;
        ring.rotation.y = 0.2;
        group.add(ring);

        const ring2 = ring.clone();
        ring2.scale.setScalar(1.12);
        ring2.rotation.x = Math.PI * 0.58;
        ring2.material = new THREE.MeshBasicMaterial({ color: 0x3ee0e6, transparent: true, opacity: 0.18 });
        group.add(ring2);

        group.rotation.z = 0.18;

        const resize = () => {
          const w = stage.clientWidth || 400;
          const h = stage.clientHeight || 400;
          renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.6));
          renderer.setSize(w, h, false);
          camera.aspect = w / h;
          camera.updateProjectionMatrix();
        };
        resize();
        window.addEventListener('resize', resize);

        const clock = new THREE.Clock();
        let visible = true;
        if ('IntersectionObserver' in window) {
          new IntersectionObserver((entries) => {
            visible = entries[0].isIntersecting;
          }, { threshold: 0 }).observe(stage);
        }

        const frame = () => {
          if (!visible) return;
          const t = clock.getElapsedTime();
          group.rotation.y = t * 0.12;
          group.rotation.x = Math.sin(t * 0.25) * 0.06;
          renderer.render(scene, camera);
          if (!reduce) requestAnimationFrame(frame);
        };
        renderer.render(scene, camera);
        if (!reduce) requestAnimationFrame(frame);
      })
      .catch(() => { stage.style.display = 'none'; });
  };

  if (reduce) {
    start(); // one static frame, no loop
  } else if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) { start(); io.disconnect(); }
    }, { rootMargin: '200px' });
    io.observe(stage);
  } else {
    start();
  }
}
