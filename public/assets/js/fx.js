/* FAST WEBS motion and interactive pieces ("Chronograph").
   Needs jQuery, GSAP, ScrollTrigger and Lenis (loaded before this file).
   Every interactive piece also works without GSAP; motion is skipped under reduced motion. */
(function ($) {
  'use strict';

  var root = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var desktop = window.matchMedia('(min-width: 1101px)');
  var hasGsap = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
  var gsap = window.gsap;
  var lenis = null;

  window.FWFx = true;

  function all(sel, scope) { return Array.prototype.slice.call((scope || document).querySelectorAll(sel)); }
  function one(sel, scope) { return (scope || document).querySelector(sel); }
  function money(n) { return '$' + n.toLocaleString('en-US'); }
  function pad(n) { return (n < 10 ? '0' : '') + n; }
  function media(map) {
    var mm = gsap.matchMedia();
    Object.keys(map).forEach(function (q) { mm.add(q, map[q]); });
  }


  /* Split headings into words that rise out of a mask ---------------------- */

  function splitWords(el) {
    if (el.getAttribute('data-split-done')) return all('.line__in', el);
    var label = el.cloneNode(true);
    all('br', label).forEach(function (br) { br.replaceWith(' '); });
    el.setAttribute('aria-label', label.textContent.replace(/\s+/g, ' ').trim());
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (child) {
        if (child.nodeType === 3) {
          var parts = child.textContent.split(/(\s+)/);
          var frag = document.createDocumentFragment();
          parts.forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
            var outer = document.createElement('span');
            outer.className = 'line';
            outer.setAttribute('aria-hidden', 'true');
            var inner = document.createElement('span');
            inner.className = 'line__in';
            inner.textContent = part;
            outer.appendChild(inner);
            frag.appendChild(outer);
          });
          child.parentNode.replaceChild(frag, child);
        } else if (child.nodeType === 1 && child.tagName !== 'BR') {
          walk(child);
        }
      });
    })(el);
    el.setAttribute('data-split-done', '1');
    return all('.line__in', el);
  }


  /* Preloader: the mark, a count to 48, then the curtain lifts (once per visit) */

  function initLoader(done) {
    var loader = one('[data-loader]');
    if (!root.classList.contains('is-first') || !loader) { done(); return; }
    loader.classList.add('is-active');
    try { sessionStorage.setItem('fw-seen', '1'); } catch (e) {}
    var count = one('[data-loader-count]', loader);
    var mark = one('.loader__mark', loader);
    var state = { h: 0 };
    var tl = gsap.timeline({
      onComplete: function () {
        root.classList.remove('is-first');
        loader.remove();
      }
    });
    tl.fromTo(mark, { scale: 0.6, opacity: 0, rotation: -40 }, { scale: 1, opacity: 1, rotation: 0, duration: 0.9, ease: 'expo.out' })
      .to(state, { h: 48, duration: 1.1, ease: 'power3.inOut', onUpdate: function () { count.textContent = pad(Math.round(state.h)); } }, 0.15)
      .add(done, '-=0.25')
      .to(loader, { yPercent: -100, duration: 0.9, ease: 'expo.inOut' }, '-=0.2');
  }


  /* Smooth scroll ----------------------------------------------------------- */

  function initLenis() {
    // Phones scroll natively: Lenis only smooths mouse wheels and costs a frame loop on touch screens.
    if (reduce || !fine || typeof window.Lenis === 'undefined') return;
    lenis = new window.Lenis({ lerp: 0.11, wheelMultiplier: 1, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    // Same-page links glide to their target.
    $(document).on('click', 'a[href^="#"]', function (e) {
      var id = this.getAttribute('href');
      if (id.length < 2) return;
      var target = document.getElementById(id.slice(1));
      if (!target) return;
      e.preventDefault();
      lenis.scrollTo(target, { offset: id === '#main' ? 0 : -90, duration: 1.4 });
      if (id === '#main') target.focus({ preventScroll: true });
    });

    // Stop the page from scrolling behind the menu and the popup.
    new MutationObserver(function () {
      if (root.classList.contains('menu-open') || root.classList.contains('dialog-open')) lenis.stop();
      else lenis.start();
    }).observe(root, { attributes: true, attributeFilter: ['class'] });
  }


  /* Navigation hides on the way down and returns on the way up ------------- */

  function initNavHide() {
    var nav = one('[data-nav]');
    if (!nav) return;
    ScrollTrigger.create({
      start: 0,
      end: 'max',
      onUpdate: function (self) {
        if (root.classList.contains('menu-open')) return;
        nav.classList.toggle('is-hidden', self.direction === 1 && self.scroll() > 480);
      }
    });
    nav.addEventListener('focusin', function () { nav.classList.remove('is-hidden'); });
  }


  /* Cursor: a ring that grows over links and shows a label over work ------- */

  function initCursor() {
    var cursor = one('[data-cursor]');
    if (!fine || !cursor || reduce) return;
    root.classList.add('has-cursor');
    var label = one('[data-cursor-label]', cursor);
    var x = gsap.quickTo(cursor, 'x', { duration: 0.45, ease: 'power3.out' });
    var y = gsap.quickTo(cursor, 'y', { duration: 0.45, ease: 'power3.out' });
    gsap.set(cursor, { x: -100, y: -100 });
    window.addEventListener('pointermove', function (e) { x(e.clientX); y(e.clientY); }, { passive: true });
    document.addEventListener('pointerover', function (e) {
      var t = e.target.closest ? e.target : null;
      if (!t) return;
      var labelled = t.closest('[data-cursor]:not(.cursor)');
      var link = t.closest('a, button, summary, input[type="range"], label');
      cursor.classList.toggle('is-label', !!labelled);
      cursor.classList.toggle('is-link', !labelled && !!link);
      cursor.classList.toggle('is-dark', !!t.closest('.is-dark, .menu, .ways__row--us, .get__panel--team'));
      if (labelled) label.textContent = labelled.getAttribute('data-cursor');
    });
    document.addEventListener('pointerleave', function () { gsap.set(cursor, { x: -100, y: -100 }); });
  }


  /* Magnetic buttons -------------------------------------------------------- */

  function initMagnetic() {
    if (!fine || reduce) return;
    all('[data-magnetic]').forEach(function (btn) {
      var x = gsap.quickTo(btn, 'x', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
      var y = gsap.quickTo(btn, 'y', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
      btn.addEventListener('pointermove', function (e) {
        var r = btn.getBoundingClientRect();
        x((e.clientX - r.left - r.width / 2) * 0.28);
        y((e.clientY - r.top - r.height / 2) * 0.36);
      });
      btn.addEventListener('pointerleave', function () { x(0); y(0); });
    });
  }


  /* The watch: real time on the hero and page tops, 48 hours in the movement */

  function setRot(el, deg) { if (el) el.setAttribute('transform', 'rotate(' + deg.toFixed(2) + ')'); }

  function watchParts(scope) {
    return {
      hour: one('[data-watch-hour]', scope),
      minute: one('[data-watch-minute]', scope),
      second: one('[data-watch-second]', scope),
      counter: one('[data-watch-counter]', scope),
      marker: one('[data-watch-marker]', scope)
    };
  }

  function initLiveWatches() {
    var watches = all('[data-watch="hero"], [data-phero-art]').map(function (el) { return { el: el, parts: watchParts(el), on: true }; });
    if (!watches.length) return;

    function tick() {
      var now = new Date();
      var ms = now.getMilliseconds();
      var s = now.getSeconds() + (reduce || !fine ? 0 : ms / 1000);
      var m = now.getMinutes() + s / 60;
      var h = (now.getHours() % 12) + m / 60;
      watches.forEach(function (w) {
        if (!w.on) return;
        setRot(w.parts.hour, h * 30);
        setRot(w.parts.minute, m * 6);
        setRot(w.parts.second, s * 6);
      });
    }
    tick();

    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          watches.forEach(function (w) { if (w.el === entry.target) w.on = entry.isIntersecting; });
        });
      });
      watches.forEach(function (w) { io.observe(w.el); });
    }

    // Touch screens and reduced motion: the second hand ticks once a second, like a quartz watch.
    if (reduce || !fine) { setInterval(tick, 1000); return; }
    if (hasGsap) gsap.ticker.add(tick); else setInterval(tick, 1000);
  }

  function initHeroWatch() {
    var watch = one('[data-watch="hero"]');
    if (!watch) return;
    var parts = watchParts(watch);
    // The 48-hour counter and marker run once round as the page opens.
    var spin = { d: 0 };
    gsap.to(spin, {
      d: 360, duration: 2.4, delay: 0.5, ease: 'power3.inOut',
      onUpdate: function () { setRot(parts.counter, spin.d); setRot(parts.marker, spin.d); }
    });
    var hero = one('[data-hero]');
    var mobileWatch = window.matchMedia('(max-width: 1100px)');
    if (hero) {
      gsap.to(watch, {
        yPercent: mobileWatch.matches ? -7 : -12,
        scale: mobileWatch.matches ? 0.97 : 0.94,
        ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.8 }
      });
    }
    var body = one('[data-tilt]', watch);
    var hoverWatch = window.matchMedia('(min-width: 1101px) and (hover: hover) and (pointer: fine)');
    if (!hoverWatch.matches || !body) return;
    var rx = gsap.quickTo(body, 'rotationX', { duration: 0.9, ease: 'power3.out' });
    var ry = gsap.quickTo(body, 'rotationY', { duration: 0.9, ease: 'power3.out' });
    if (!hero) return;
    hero.addEventListener('pointermove', function (e) {
      var r = watch.getBoundingClientRect();
      var dx = (e.clientX - (r.left + r.width / 2)) / window.innerWidth;
      var dy = (e.clientY - (r.top + r.height / 2)) / window.innerHeight;
      ry(dx * 22);
      rx(-dy * 18);
    });
    hero.addEventListener('pointerleave', function () { rx(0); ry(0); });
  }


  /* Headings rise word by word -------------------------------------------- */

  function initSplits() {
    all('[data-split]').forEach(function (el) {
      var words = splitWords(el);
      el.style.visibility = 'visible';
      if (el.closest('[data-hero]')) return;
      gsap.from(words, {
        yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.045,
        scrollTrigger: { trigger: el, start: 'top 86%', once: true }
      });
    });
    var statement = one('.footer__statement');
    if (statement) {
      var words = splitWords(statement);
      gsap.from(words, { yPercent: 110, duration: 1.2, ease: 'expo.out', stagger: 0.05, scrollTrigger: { trigger: statement, start: 'top 85%', once: true } });
    }
  }

  function heroIntro() {
    var title = one('[data-hero] [data-split]');
    if (!title) return;
    var words = all('.line__in', title);
    gsap.from(words, { yPercent: 115, duration: 1.3, ease: 'expo.out', stagger: 0.06, delay: 0.05 });
  }


  /* Recently launched: a screenshot follows the cursor -------------------- */

  function initPreviews() {
    var list = one('[data-launched]');
    var float = one('[data-preview-float]');
    if (!list || !float || !fine || reduce) return;
    var img = one('img', float);
    var x = gsap.quickTo(float, 'x', { duration: 0.6, ease: 'power3.out' });
    var y = gsap.quickTo(float, 'y', { duration: 0.6, ease: 'power3.out' });
    var r = gsap.quickTo(float, 'rotation', { duration: 0.8, ease: 'power3.out' });
    var lastX = 0;
    gsap.set(float, { xPercent: -50, yPercent: -50, x: 0, y: 0 });
    list.addEventListener('pointermove', function (e) {
      x(e.clientX + 40);
      y(e.clientY);
      r(Math.max(-8, Math.min(8, (e.clientX - lastX) * 0.4)));
      lastX = e.clientX;
    });
    all('[data-preview]', list).forEach(function (link) {
      link.addEventListener('pointerenter', function () {
        img.src = link.getAttribute('data-preview');
        gsap.to(float, { opacity: 1, scale: 1, duration: 0.5, ease: 'expo.out', overwrite: 'auto' });
      });
    });
    list.addEventListener('pointerleave', function () {
      gsap.to(float, { opacity: 0, scale: 0.6, duration: 0.4, ease: 'power3.in', overwrite: 'auto' });
    });
  }


  /* The problem: words light up as you read ------------------------------- */

  function initWords() {
    all('[data-words]').forEach(function (el) {
      all('.problem__line', el).forEach(function (line) {
        line.innerHTML = line.textContent.split(/\s+/).filter(Boolean).map(function (w) { return '<span class="w">' + w.replace(/</g, '&lt;') + '</span>'; }).join(' ');
      });
      // Unlit words keep 3:1 contrast: ink lines start at 0.5, the blue lines at 0.75.
      gsap.fromTo(all('.w', el), { opacity: function (i, w) { return w.parentNode.matches(':nth-child(n+3)') ? 0.75 : 0.5; } }, {
        opacity: 1, ease: 'none', stagger: fine ? 0.12 : 0.05, duration: fine ? 0.5 : 0.35,
        // Touch screens: the words light up once in sequence instead of following each scroll frame.
        scrollTrigger: fine ? { trigger: el, start: 'top 78%', end: 'bottom 48%', scrub: true } : { trigger: el, start: 'top 70%', once: true }
      });
    });
  }


  /* What you're buying: earlier panels sink as the next one arrives ------- */

  function initStack() {
    var panels = all('[data-stack-panel]');
    if (panels.length < 2) return;
    media({
      '(min-width: 1101px)': function () {
        panels.forEach(function (panel, i) {
          var next = panels[i + 1];
          if (!next) return;
          gsap.to(panel, {
            scale: 0.9, yPercent: -3, ease: 'none',
            scrollTrigger: { trigger: next, start: 'top bottom', end: 'top 20%', scrub: true }
          });
        });
      }
    });
  }


  /* Count up ---------------------------------------------------------------- */

  function initCounts() {
    all('[data-count]').forEach(function (el) {
      var end = parseInt(el.getAttribute('data-count'), 10) || 0;
      var state = { n: 0 };
      gsap.to(state, {
        n: end, duration: 1.8, ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        onUpdate: function () { el.textContent = Math.round(state.n); }
      });
    });
  }


  /* The 48-hour movement: pinned, the watch winds and the website assembles */

  function initMovement() {
    var section = one('[data-movement]');
    if (!section) return;
    var parts = watchParts(one('[data-watch="movement"]', section));
    var hours = one('[data-movement-hours]', section);
    var stateLabel = one('[data-frame-state]', section);
    var steps = all('.movement__step', section);
    var rects = all('.movement__wire rect', section);
    var site = one('.movement__site', section);
    var scan = one('.movement__scan', section);
    var screen = one('.movement__screen', section);
    var labels = [[0, 'Brief received'], [8, 'Planning pages'], [16, 'Designing'], [24, 'Preview sent'], [32, 'Building'], [42, 'Testing'], [48, 'Live']];

    function show(h) {
      hours.textContent = pad(Math.floor(h));
      setRot(parts.hour, h * 30);
      setRot(parts.minute, h * 360);
      setRot(parts.second, h * 2160);
      setRot(parts.counter, h / 48 * 360);
      setRot(parts.marker, h / 48 * 360);
      var label = labels[0][1];
      labels.forEach(function (l) { if (h >= l[0] - 0.01) label = l[1]; });
      stateLabel.textContent = label;
      steps.forEach(function (step, i) {
        var at = parseInt(step.getAttribute('data-step'), 10) || 0;
        var nextAt = steps[i + 1] ? parseInt(steps[i + 1].getAttribute('data-step'), 10) : 99;
        step.classList.toggle('is-active', h >= at - 0.01 && (h < nextAt - 0.01 || i === steps.length - 1));
      });
    }

    if (reduce || !hasGsap) {
      show(48);
      steps.forEach(function (s) { s.classList.add('is-active'); });
      if (site) site.style.opacity = 1;
      return;
    }

    rects.forEach(function (rect) {
      var len = rect.getTotalLength ? rect.getTotalLength() : 1000;
      rect.style.strokeDasharray = len;
      rect.style.strokeDashoffset = len;
    });

    var clock = { h: 0 };
    function build(trigger) {
      var tl = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: trigger });
      tl.to(clock, { h: 48, duration: 1, onUpdate: function () { show(clock.h); } }, 0)
        .to(rects, { strokeDashoffset: 0, duration: 0.32, stagger: 0.012 }, 0.02)
        .fromTo(scan, { opacity: 0, y: 0 }, { opacity: 1, duration: 0.04 }, 0.45)
        .to(scan, { y: function () { return screen.offsetHeight; }, duration: 0.3 }, 0.45)
        .to(scan, { opacity: 0, duration: 0.05 }, 0.75)
        .fromTo(site, { opacity: 0, scale: 1.04 }, { opacity: 1, scale: 1, duration: 0.3 }, 0.48)
        .to(rects, { opacity: 0.15, duration: 0.2 }, 0.6);
      return tl;
    }

    media({
      '(min-width: 1101px)': function () {
        build({ trigger: section, start: 'top top', end: '+=2600', pin: one('.movement__pin', section), scrub: 0.8, invalidateOnRefresh: true });
      },
      '(max-width: 1100px)': function () {
        // Phones: the 48 hours play once as the stage comes into view, so scrolling stays light.
        build({ trigger: one('.movement__stage', section), start: 'top 70%', once: true }).duration(2.8);
      }
    });
    show(0);
  }


  /* After launch: the chat simulator -------------------------------------- */

  function initChat() {
    var box = one('[data-chat]');
    if (!box) return;
    var thread = one('[data-chat-thread]', box);
    var chips = all('.chip', box);
    var timers = [];

    function bubble(cls, text, who) {
      var p = document.createElement('p');
      p.className = cls;
      var sr = document.createElement('span');
      sr.className = 'sr-only';
      sr.textContent = who + ': ';
      p.appendChild(sr);
      p.appendChild(document.createTextNode(text));
      return p;
    }

    function play(chip) {
      timers.forEach(clearTimeout);
      timers = [];
      chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
      var verdictText = chip.getAttribute('data-verdict') || '';
      var you = bubble('chat__msg chat__msg--you', chip.getAttribute('data-ask'), 'You');
      var pm = bubble('chat__msg chat__msg--pm', chip.getAttribute('data-reply'), 'Your project manager');
      var verdict = document.createElement('p');
      verdict.className = 'chat__verdict';
      verdict.setAttribute('data-state', verdictText.toLowerCase().replace(/[^a-z]+/g, '-'));
      verdict.textContent = verdictText;
      thread.innerHTML = '';
      thread.appendChild(you);
      if (reduce || !hasGsap) {
        thread.appendChild(pm);
        thread.appendChild(verdict);
        return;
      }
      gsap.from(you, { y: 18, opacity: 0, scale: 0.96, transformOrigin: '100% 100%', duration: 0.5, ease: 'expo.out' });
      var typing = document.createElement('p');
      typing.className = 'chat__typing';
      typing.setAttribute('aria-hidden', 'true');
      typing.innerHTML = '<i></i><i></i><i></i>';
      timers.push(setTimeout(function () {
        thread.appendChild(typing);
        gsap.from(typing, { y: 10, opacity: 0, duration: 0.35, ease: 'expo.out' });
      }, 380));
      timers.push(setTimeout(function () {
        typing.remove();
        thread.appendChild(pm);
        gsap.from(pm, { y: 18, opacity: 0, scale: 0.96, transformOrigin: '0% 100%', duration: 0.6, ease: 'expo.out' });
      }, 1300));
      timers.push(setTimeout(function () {
        thread.appendChild(verdict);
        gsap.from(verdict, { scale: 0.4, opacity: 0, rotation: -12, duration: 0.7, ease: 'back.out(2.2)' });
      }, 1750));
    }

    chips.forEach(function (chip) { chip.addEventListener('click', function () { play(chip); }); });
  }


  /* Why it works: the bezel turns to each reason -------------------------- */

  function initWhy() {
    var box = one('[data-why]');
    if (!box) return;
    var ring = one('[data-why-ring]', box);
    var num = one('[data-why-num]', box);
    var items = all('[data-why-item]', box);
    media({
      '(min-width: 1101px)': function () {
        items.forEach(function (item, i) {
          ScrollTrigger.create({
            trigger: item, start: 'top 62%', end: 'bottom 38%',
            onToggle: function (self) {
              if (!self.isActive) return;
              items.forEach(function (it) { it.classList.toggle('is-active', it === item); });
              num.textContent = i + 1;
              gsap.to(ring, { rotation: -i * 90, svgOrigin: '0 0', duration: 1.1, ease: 'expo.out', overwrite: true });
              // Turn each numeral back so it stays upright while the ring turns.
              gsap.to(all('[data-why-label]', box), { rotation: i * 90, transformOrigin: '50% 50%', duration: 1.1, ease: 'expo.out', overwrite: true });
              gsap.fromTo(num, { opacity: 0, y: 8 }, { opacity: 1, y: 0, duration: 0.5, ease: 'expo.out' });
            }
          });
        });
      }
    });
  }


  /* Our work: a horizontal gallery inside the vertical scroll ------------- */

  function initGallery() {
    var section = one('[data-gallery]');
    if (!section) return;
    var track = one('[data-gallery-track]', section);
    var viewport = one('.gallery__viewport', section);
    media({
      '(min-width: 1101px)': function () {
        root.classList.add('has-hpan');
        function distance() {
          var padL = parseFloat(getComputedStyle(viewport).paddingLeft) || 0;
          return Math.max(0, track.scrollWidth + padL * 2 - document.documentElement.clientWidth);
        }
        var tween = gsap.to(track, {
          x: function () { return -distance(); }, ease: 'none',
          scrollTrigger: { trigger: section, start: 'top top', end: function () { return '+=' + distance(); }, pin: true, scrub: 0.8, invalidateOnRefresh: true }
        });
        all('.gallery__media img:first-child', section).forEach(function (img) {
          gsap.fromTo(img, { scale: 1.12 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: img, containerAnimation: tween, start: 'left right', end: 'center center', scrub: true } });
        });
        return function () { root.classList.remove('has-hpan'); gsap.set(track, { x: 0 }); };
      }
    });
  }


  /* Price: the months dial ------------------------------------------------- */

  function initPrice() {
    var box = one('[data-price]');
    if (!box) return;
    var range = one('[data-price-range]', box);
    var total = one('[data-price-total]', box);
    var note = one('[data-price-note]', box);
    var months = one('[data-price-months]', box);
    var segs = all('[data-seg]', box);
    var shown = { v: 150 + 50 * 11 };

    function update(animate) {
      var m = parseInt(range.value, 10) || 1;
      var sum = 150 + 50 * (m - 1);
      months.textContent = m;
      note.textContent = m === 1 ? 'for your first month' : 'over ' + m + ' months';
      range.style.setProperty('--fill', ((m - 1) / 23 * 100) + '%');
      range.setAttribute('aria-valuetext', m + (m === 1 ? ' month, ' : ' months, ') + money(sum) + ' in total');
      segs.forEach(function (seg) { seg.classList.toggle('is-on', parseInt(seg.getAttribute('data-seg'), 10) <= m); });
      if (animate && hasGsap && !reduce) {
        gsap.to(shown, { v: sum, duration: 0.6, ease: 'expo.out', overwrite: true, onUpdate: function () { total.textContent = money(Math.round(shown.v / 10) * 10); } });
      } else {
        shown.v = sum;
        total.textContent = money(sum);
      }
    }
    range.addEventListener('input', function () { update(true); });
    update(false);
  }


  /* Own it: the key turns into the lock ----------------------------------- */

  function initKey() {
    all('[data-own]').forEach(function (box) {
      var key = one('[data-key]', box);
      var figure = one('.own__figure', box);
      if (!key) return;
      var tl = gsap.timeline({ scrollTrigger: { trigger: box, start: 'top 75%', end: 'center 50%', scrub: 0.8 } });
      tl.fromTo(key, { rotation: -120, svgOrigin: '160 160' }, { rotation: 0, svgOrigin: '160 160', ease: 'power2.out' })
        .fromTo(figure, { scale: 0.6, opacity: 0 }, { scale: 1, opacity: 1, ease: 'back.out(2)' }, 0.55);
    });
  }


  /* Your business: pick a trade and see its pages ------------------------- */

  function initTrade() {
    var box = one('[data-trade]');
    if (!box) return;
    var chips = all('.chip', box);
    var name = one('[data-trade-name]', box);
    var list = one('[data-trade-pages]', box);
    var cta = one('[data-trade-cta]', box);

    function pick(chip, animate) {
      chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
      var trade = chip.getAttribute('data-name') || chip.textContent;
      var pages = (chip.getAttribute('data-pages') || '').split(',').map(function (p) { return p.trim(); }).filter(Boolean);
      name.textContent = trade.toLowerCase();
      list.innerHTML = '';
      pages.concat(['About', 'Contact']).forEach(function (p, i) {
        var li = document.createElement('li');
        li.textContent = p;
        if (i >= pages.length) li.className = 'trade__fixed';
        list.appendChild(li);
      });
      if (cta) cta.setAttribute('data-inquiry-message', 'Type of business: ' + trade + '. We’d like a website with these pages: Home, ' + pages.join(', ') + ', About and Contact.');
      if (animate && hasGsap && !reduce) {
        gsap.from(list.children, { x: -18, opacity: 0, duration: 0.55, ease: 'expo.out', stagger: 0.05 });
      }
    }
    chips.forEach(function (chip) { chip.addEventListener('click', function () { pick(chip, true); }); });
    var first = chips.filter(function (c) { return c.getAttribute('aria-pressed') === 'true'; })[0] || chips[0];
    if (first) pick(first, false);
  }


  /* Smaller pieces: page-top watch, closing mark, journey rail ----------- */

  function initDrift() {
    var art = fine && one('[data-phero-art] .watch__svg');
    if (art) gsap.to(art, { rotation: 40, ease: 'none', scrollTrigger: { trigger: '.phero', start: 'top top', end: 'bottom top', scrub: true } });
    if (fine) all('.cta__dial svg').forEach(function (svg) {
      gsap.fromTo(svg, { rotation: -30 }, { rotation: 30, ease: 'none', scrollTrigger: { trigger: svg.closest('.cta'), start: 'top bottom', end: 'bottom top', scrub: true } });
    });
    all('[data-journey]').forEach(function (list) {
      gsap.fromTo(list, { '--fill': 0 }, { '--fill': 1, ease: 'none', scrollTrigger: { trigger: list, start: 'top 70%', end: 'bottom 60%', scrub: true } });
    });
    all('.ways__row--us').forEach(function (row) {
      gsap.from(row, { scale: 0.94, ease: 'expo.out', duration: 1.4, scrollTrigger: { trigger: row, start: 'top 85%', once: true } });
    });
  }


  /* Looping decorations pause off screen ---------------------------------- */

  function initOnscreen() {
    var els = all('.refund__seal');
    if (!('IntersectionObserver' in window)) { els.forEach(function (el) { el.classList.add('is-onscreen'); }); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { e.target.classList.toggle('is-onscreen', e.isIntersecting); });
    });
    els.forEach(function (el) { io.observe(el); });
  }


  /* Start ------------------------------------------------------------------- */

  $(function () {
    // These work with or without GSAP.
    initLiveWatches();
    initOnscreen();
    initPrice();
    initTrade();

    if (!hasGsap) {
      root.classList.remove('is-first');
      all('[data-split]').forEach(function (el) { el.style.visibility = 'visible'; });
      initChat();
      initMovement();
      return;
    }

    gsap.registerPlugin(ScrollTrigger);
    initChat();

    if (reduce) {
      root.classList.remove('is-first');
      all('[data-split]').forEach(function (el) { el.style.visibility = 'visible'; });
      initMovement();
      return;
    }

    initLenis();
    initNavHide();
    initCursor();
    initMagnetic();
    initSplits();
    initPreviews();
    initWords();
    initStack();
    initCounts();
    initMovement();
    initWhy();
    initGallery();
    initKey();
    initDrift();

    initLoader(function () {
      root.classList.remove('is-first');
      heroIntro();
      initHeroWatch();
    });

    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ScrollTrigger.refresh(); });
    window.addEventListener('load', function () { ScrollTrigger.refresh(); });
  });
})(jQuery);
