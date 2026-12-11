/*
  FAST WEBS: site interactions
  Plain JavaScript with jQuery, no other libraries.
  Every effect respects "reduce motion" and the page still works without it.
  Contact details (phone, WhatsApp messages) live in js/config.js.
*/
(function ($) {
  'use strict';

  window.FWReady = true;

  var root = document.documentElement;
  var body = document.body;
  var config = window.FW_CONFIG || {};
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var locale = (navigator.language || 'en-US').indexOf('en') === 0 ? navigator.language : 'en-GB';
  var viewW = window.innerWidth;
  var viewH = window.innerHeight;
  var motionPaused = false;

  root.classList.add('js');


  /* Helpers ---------------------------------------------------------------- */

  function clamp(v, min, max) { return Math.min(max, Math.max(min, v)); }
  function lerp(a, b, t) { return a + (b - a) * t; }
  function damp(a, b, lambda, dt) { return lerp(a, b, 1 - Math.exp(-lambda * dt / 1000)); }
  function easeOutExpo(t) { return t >= 1 ? 1 : 1 - Math.pow(2, -10 * t); }
  function easeInOutCubic(t) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }
  function toArray(list) { return Array.prototype.slice.call(list); }

  function watch(el, callback, options) {
    if (!el || !('IntersectionObserver' in window)) { callback(true); return null; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { callback(entry.isIntersecting, entry); });
    }, options || {});
    io.observe(el);
    return io;
  }


  /* One animation loop for the whole page ---------------------------------- */
  /* Each task returns true while it still needs frames; the loop sleeps
     when every task is idle and wakes on scroll, wheel or pointer input. */

  var Loop = (function () {
    var tasks = [];
    var running = false;
    var last = 0;
    var idle = 0;

    function frame(now) {
      var dt = Math.min(50, now - last || 16.7);
      var busy = false;
      last = now;
      for (var i = 0; i < tasks.length; i++) {
        if (tasks[i](dt, now)) busy = true;
      }
      idle = busy ? 0 : idle + 1;
      if (idle > 20) { running = false; return; }
      requestAnimationFrame(frame);
    }

    return {
      add: function (fn) { tasks.push(fn); },
      wake: function () {
        idle = 0;
        if (!running) {
          running = true;
          last = performance.now();
          requestAnimationFrame(frame);
        }
      }
    };
  })();


  /* Contact links: WhatsApp, phone and email from js/config.js -------------- */

  var phone = config.phone || '';
  var phoneDigits = phone.replace(/\D/g, '');
  var messages = config.messages || {};

  function whatsappLink(text) {
    return 'https://wa.me/' + phoneDigits + (text ? '?text=' + encodeURIComponent(text) : '');
  }

  function wireContacts() {
    $('[data-wa]').each(function () {
      var key = this.getAttribute('data-wa');
      this.href = whatsappLink(messages[key] || messages.general || '');
      this.target = '_blank';
      this.rel = 'noopener';
    });
    $('[data-tel]').attr('href', 'tel:+' + phoneDigits);
    $('[data-phone]').text(phone);
    $('[data-year]').text(new Date().getFullYear());
  }


  /* "Live by" dates: today plus 48 hours, in the visitor's own format ------- */

  function fillDates() {
    var live = new Date(Date.now() + 48 * 3600 * 1000);
    try {
      var dateText = new Intl.DateTimeFormat(locale, { weekday: 'short', month: 'short', day: 'numeric' }).format(live);
      var dayText = new Intl.DateTimeFormat(locale, { weekday: 'long' }).format(live);
      $('[data-golive]').text(dateText);
      $('[data-golive-day]').text('by ' + dayText);
    } catch (e) { /* Older browsers keep the "in 48 hours" fallback text. */ }
  }


  /* Split headings into words for the rising reveal ------------------------- */

  function splitWords(el) {
    var index = 0;
    (function walk(node) {
      toArray(node.childNodes).forEach(function (child) {
        if (child.nodeType === 3) {
          var parts = child.textContent.split(/([ \t\n\r]+)/);
          var frag = document.createDocumentFragment();
          parts.forEach(function (part) {
            if (!part) return;
            if (/^[ \t\n\r]+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
            var outer = document.createElement('span');
            var inner = document.createElement('span');
            outer.className = 'w';
            inner.className = 'w__i';
            inner.style.setProperty('--wi', index++);
            inner.textContent = part;
            outer.appendChild(inner);
            frag.appendChild(outer);
          });
          node.replaceChild(frag, child);
        } else if (child.nodeType === 1 && child.tagName !== 'BR') {
          walk(child);
        }
      });
    })(el);
  }

  function splitHeadings() {
    $('[data-split]').each(function () { splitWords(this); });
  }


  /* Reveal on scroll ------------------------------------------------------- */

  function initReveal() {
    $('[data-stagger]').each(function () {
      $(this).children().each(function (i) { this.style.setProperty('--i', i); });
    });

    var targets = $('[data-reveal], [data-stagger], [data-split], [data-chart]');
    if (!('IntersectionObserver' in window) || reduceMotion) {
      targets.addClass('is-in');
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0 });
    targets.each(function () { io.observe(this); });
  }


  /* Number counters -------------------------------------------------------- */

  function runCounter(el) {
    var target = parseFloat(el.getAttribute('data-count')) || 0;
    var prefix = el.getAttribute('data-prefix') || '';
    var suffix = el.getAttribute('data-suffix') || '';
    if (reduceMotion) { el.textContent = prefix + target + suffix; return; }
    var start = performance.now();
    var duration = 1600;
    (function tick(now) {
      var t = clamp((now - start) / duration, 0, 1);
      el.textContent = prefix + Math.round(target * easeOutExpo(t)) + suffix;
      if (t < 1) requestAnimationFrame(tick);
    })(start);
  }

  function initCounters() {
    $('[data-count]').each(function () {
      var el = this;
      var io = watch(el, function (visible) {
        if (!visible) return;
        if (io) io.disconnect();
        runCounter(el);
      }, { threshold: 0.6 });
    });
  }


  /* Smooth wheel scrolling (desktop mouse and trackpad only) ---------------- */

  var Smooth = {
    enabled: finePointer && !reduceMotion,
    active: false,
    current: 0,
    target: 0
  };

  function maxScroll() {
    return Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
  }

  function canScrollInside(el, dy) {
    while (el && el !== body && el !== root) {
      if (el.nodeType === 1) {
        if (el.hasAttribute('data-native-scroll')) return true;
        var oy = window.getComputedStyle(el).overflowY;
        if ((oy === 'auto' || oy === 'scroll') && el.scrollHeight > el.clientHeight + 1) {
          if (dy > 0 && el.scrollTop + el.clientHeight < el.scrollHeight - 1) return true;
          if (dy < 0 && el.scrollTop > 0) return true;
        }
      }
      el = el.parentElement;
    }
    return false;
  }

  function initSmoothScroll() {
    if (!Smooth.enabled) return;

    window.addEventListener('wheel', function (e) {
      if (e.ctrlKey || e.defaultPrevented) return;
      if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
      if (root.classList.contains('menu-open') || root.classList.contains('dialog-open')) return;
      var dy = e.deltaY;
      if (e.deltaMode === 1) dy *= 32;
      else if (e.deltaMode === 2) dy *= viewH;
      if (canScrollInside(e.target, dy)) return;
      e.preventDefault();
      if (!Smooth.active) {
        Smooth.current = window.scrollY;
        Smooth.target = Smooth.current;
      }
      Smooth.target = clamp(Smooth.target + dy, 0, maxScroll());
      Smooth.active = true;
      Loop.wake();
    }, { passive: false });

    // Keyboard and scrollbar scrolling take over straight away.
    window.addEventListener('keydown', function (e) {
      if (/^(ArrowUp|ArrowDown|PageUp|PageDown|Home|End| |Spacebar)$/.test(e.key)) Smooth.active = false;
    });
    window.addEventListener('mousedown', function () { Smooth.active = false; });

    Loop.add(function (dt) {
      if (!Smooth.active) return false;
      Smooth.current = damp(Smooth.current, Smooth.target, 9, dt);
      if (Math.abs(Smooth.target - Smooth.current) < 0.4) {
        Smooth.current = Smooth.target;
        Smooth.active = false;
      }
      window.scrollTo(0, Smooth.current);
      return Smooth.active;
    });
  }

  function scrollToElement(el) {
    var y = clamp(el.getBoundingClientRect().top + window.scrollY - 100, 0, maxScroll());
    if (Smooth.enabled) {
      if (!Smooth.active) Smooth.current = window.scrollY;
      Smooth.target = y;
      Smooth.active = true;
      Loop.wake();
    } else {
      window.scrollTo({ top: y, behavior: reduceMotion ? 'auto' : 'smooth' });
    }
  }

  function initAnchors() {
    $(document).on('click', 'a[href^="#"]', function (e) {
      var hash = this.getAttribute('href');
      if (hash.length < 2) return;
      var target = document.getElementById(hash.slice(1));
      if (!target) return;
      e.preventDefault();
      if (target.tagName === 'DETAILS') target.open = true;
      scrollToElement(target);
      if (history.pushState) history.pushState(null, '', hash);
      if (!/^(A|BUTTON|INPUT|SELECT|TEXTAREA|SUMMARY)$/.test(target.tagName) && !target.hasAttribute('tabindex')) {
        target.setAttribute('tabindex', '-1');
      }
      target.focus({ preventScroll: true });
    });

    if (location.hash.length > 1) {
      var initial = document.getElementById(location.hash.slice(1));
      if (initial && initial.tagName === 'DETAILS') initial.open = true;
    }
  }


  /* Scroll-driven updates: progress bar, nav, parallax, the pan section ---- */

  var nav = document.querySelector('[data-nav]');
  var progressBar = document.querySelector('.progress');
  var lastY = -1;
  var navHidden = false;
  var menuOpen = false;
  var marqueeVelocity = 0;
  var parallaxItems = [];
  var updatePan = function () {};
  var scrollHooks = [];

  function measureParallax() {
    parallaxItems = $('[data-parallax]').map(function () {
      var top = 0;
      var node = this;
      while (node) { top += node.offsetTop; node = node.offsetParent; }
      return { el: this, speed: parseFloat(this.getAttribute('data-parallax')) || 0, center: top + this.offsetHeight / 2 };
    }).get();
  }

  function updateParallax(y) {
    if (reduceMotion) return;
    var mid = y + viewH / 2;
    for (var i = 0; i < parallaxItems.length; i++) {
      var item = parallaxItems[i];
      var d = item.center - mid;
      if (Math.abs(d) > viewH * 1.6) continue;
      item.el.style.transform = 'translate3d(0,' + (d * item.speed).toFixed(1) + 'px,0)';
    }
  }

  function initScrollEffects() {
    window.addEventListener('scroll', Loop.wake, { passive: true });

    Loop.add(function () {
      var y = window.scrollY;
      if (y === lastY) return false;
      var delta = lastY < 0 ? 0 : y - lastY;
      var max = maxScroll();

      if (progressBar) progressBar.style.setProperty('--p', max > 0 ? (y / max).toFixed(4) : '0');

      if (nav) {
        nav.classList.toggle('is-scrolled', y > 24);
        if (!menuOpen) {
          if (delta > 4 && y > 480 && !navHidden && !nav.contains(document.activeElement)) {
            nav.classList.add('is-hidden');
            navHidden = true;
          } else if ((delta < -4 || y < 200) && navHidden) {
            nav.classList.remove('is-hidden');
            navHidden = false;
          }
        }
      }

      updateParallax(y);
      updatePan();
      for (var i = 0; i < scrollHooks.length; i++) scrollHooks[i](y);
      marqueeVelocity += delta;
      lastY = y;
      return true;
    });
  }


  /* Mobile menu ------------------------------------------------------------ */

  function initMenu() {
    var menu = document.getElementById('menu');
    var burger = document.querySelector('.nav__burger');
    if (!menu || !burger) return;

    function focusables() {
      return [burger].concat(toArray(menu.querySelectorAll('a[href], button:not([disabled])')));
    }

    function setMenu(open) {
      menuOpen = open;
      menu.classList.toggle('is-open', open);
      if (open) menu.removeAttribute('inert');
      else menu.setAttribute('inert', '');
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      root.classList.toggle('menu-open', open);
      if (nav) nav.classList.remove('is-hidden');
      navHidden = false;
      if (open) {
        setTimeout(function () {
          var first = menu.querySelector('a');
          if (first) first.focus();
        }, 120);
      }
    }

    burger.addEventListener('click', function () { setMenu(!menuOpen); });
    $(menu).on('click', 'a', function () { setMenu(false); });

    document.addEventListener('keydown', function (e) {
      if (!menuOpen) return;
      if (e.key === 'Escape') {
        setMenu(false);
        burger.focus();
        return;
      }
      if (e.key !== 'Tab') return;
      var items = focusables();
      var first = items[0];
      var last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });

    $(window).on('resize', function () {
      if (menuOpen && window.innerWidth >= 1024) setMenu(false);
    });
  }


  /* Pointer effects: glow, magnetic buttons, tilting cards ----------------- */

  function initPointerEffects() {
    if (!finePointer || reduceMotion) return;

    var glow = document.querySelector('.glow-cursor');
    var pointer = { x: viewW / 2, y: viewH / 2, gx: viewW / 2, gy: viewH / 2, moved: false };

    window.addEventListener('pointermove', function (e) {
      pointer.x = e.clientX;
      pointer.y = e.clientY;
      if (!pointer.moved) {
        pointer.moved = true;
        pointer.gx = e.clientX;
        pointer.gy = e.clientY;
        root.classList.add('has-pointer');
      }
      Loop.wake();
    }, { passive: true });

    if (glow) {
      Loop.add(function (dt) {
        if (!pointer.moved) return false;
        pointer.gx = damp(pointer.gx, pointer.x, 6, dt);
        pointer.gy = damp(pointer.gy, pointer.y, 6, dt);
        glow.style.transform = 'translate3d(' + pointer.gx.toFixed(1) + 'px,' + pointer.gy.toFixed(1) + 'px,0)';
        return Math.abs(pointer.gx - pointer.x) + Math.abs(pointer.gy - pointer.y) > 0.5;
      });
    }

    $(document)
      .on('pointermove', '.magnetic', function (e) {
        var r = this.getBoundingClientRect();
        var mx = clamp((e.clientX - (r.left + r.width / 2)) * 0.22, -10, 10);
        var my = clamp((e.clientY - (r.top + r.height / 2)) * 0.3, -8, 8);
        this.style.setProperty('--mx', mx.toFixed(1) + 'px');
        this.style.setProperty('--my', my.toFixed(1) + 'px');
      })
      .on('pointerleave', '.magnetic', function () {
        this.style.setProperty('--mx', '0px');
        this.style.setProperty('--my', '0px');
      });

    $('[data-tilt]').each(function () {
      var card = this;
      var shine = card.querySelector('.price-card__shine');
      var frame = 0;
      var lastEvent = null;

      function apply() {
        frame = 0;
        if (!lastEvent) return;
        if (card.hasAttribute('data-reveal') && !card.classList.contains('is-in')) return;
        var r = card.getBoundingClientRect();
        var px = (lastEvent.clientX - r.left) / r.width;
        var py = (lastEvent.clientY - r.top) / r.height;
        card.style.transform = 'perspective(1000px) rotateX(' + ((0.5 - py) * 8).toFixed(2) + 'deg) rotateY(' + ((px - 0.5) * 10).toFixed(2) + 'deg)';
        if (shine) {
          shine.style.setProperty('--sx', (lastEvent.clientX - r.left).toFixed(0) + 'px');
          shine.style.setProperty('--sy', (lastEvent.clientY - r.top).toFixed(0) + 'px');
        }
      }

      card.addEventListener('pointermove', function (e) {
        lastEvent = e;
        if (!frame) frame = requestAnimationFrame(apply);
      });

      card.addEventListener('pointerleave', function () {
        cancelAnimationFrame(frame);
        frame = 0;
        lastEvent = null;
        card.style.transform = '';
        if (shine) {
          shine.style.removeProperty('--sx');
          shine.style.removeProperty('--sy');
        }
      });
    });
  }


  /* Hero: the 48-hour dial and pointer depth ------------------------------- */

  function initDial() {
    var dial = document.querySelector('[data-dial]');
    if (!dial) return;

    var ns = 'http://www.w3.org/2000/svg';
    var ticksGroup = dial.querySelector('[data-dial-ticks]');
    var ring = dial.querySelector('.dial__progress');
    var arm = dial.querySelector('[data-dial-arm]');
    var hourEl = dial.querySelector('[data-dial-hour]');
    var statusEl = dial.querySelector('[data-dial-status]');
    var ticks = [];
    var statuses = [
      [0, 'Brief received'],
      [1, 'Designing your look'],
      [14, 'Building every page'],
      [32, 'Testing and polishing'],
      [44, 'Going live'],
      [48, 'Live on your domain']
    ];

    for (var i = 0; i < 48; i++) {
      var angle = (i / 48) * Math.PI * 2 - Math.PI / 2;
      var major = i % 6 === 0;
      var r1 = major ? 270 : 277;
      var line = document.createElementNS(ns, 'line');
      line.setAttribute('x1', (300 + Math.cos(angle) * r1).toFixed(1));
      line.setAttribute('y1', (300 + Math.sin(angle) * r1).toFixed(1));
      line.setAttribute('x2', (300 + Math.cos(angle) * 288).toFixed(1));
      line.setAttribute('y2', (300 + Math.sin(angle) * 288).toFixed(1));
      line.setAttribute('class', 'dial__tick' + (major ? ' dial__tick--major' : ''));
      ticksGroup.appendChild(line);
      ticks.push(line);
    }

    var lastHour = -1;

    function render(hours, live, keepText) {
      var p = hours / 48;
      ring.style.strokeDasharray = (p * 100).toFixed(2) + ' 100';
      arm.style.transform = 'rotate(' + (p * 360).toFixed(2) + 'deg)';
      dial.classList.toggle('is-live', !!live);
      if (keepText) return;
      var h = Math.min(48, Math.floor(hours + 0.0001));
      if (h === lastHour) return;
      lastHour = h;
      hourEl.textContent = (h < 10 ? '0' : '') + h;
      for (var k = 0; k < ticks.length; k++) ticks[k].classList.toggle('is-lit', k < h);
      var label = statuses[0][1];
      for (var s = 0; s < statuses.length; s++) {
        if (h >= statuses[s][0]) label = statuses[s][1];
      }
      statusEl.textContent = label;
      dial.setAttribute('aria-valuenow', h);
      dial.setAttribute('aria-valuetext', 'Hour ' + h + ': ' + label);
    }

    var build = 7000;
    var hold = 2400;
    var reset = 800;
    var cycle = build + hold + reset;
    var start = null;
    var visible = true;
    var shown = reduceMotion ? 48 : 0;
    var target = shown;
    var manual = false;
    var dragging = false;
    var resumeTimer = 0;

    render(shown, false);

    // Visitors can drag the dial, tap the ring or use the arrow keys. The
    // automatic sweep pauses while they explore and picks up again after.
    function setHours(h) {
      target = clamp(h, 0, 48);
      if (reduceMotion) {
        shown = target;
        render(shown, shown >= 48);
      } else {
        Loop.wake();
      }
    }

    function takeOver() {
      manual = true;
      clearTimeout(resumeTimer);
      target = shown;
    }

    function inverseEase(y) {
      var lo = 0;
      var hi = 1;
      for (var i = 0; i < 24; i++) {
        var mid = (lo + hi) / 2;
        if (easeInOutCubic(mid) < y) lo = mid; else hi = mid;
      }
      return (lo + hi) / 2;
    }

    function scheduleResume() {
      clearTimeout(resumeTimer);
      if (reduceMotion) return;
      resumeTimer = setTimeout(function () {
        if (dragging || document.activeElement === dial) return;
        manual = false;
        start = performance.now() - build * inverseEase(shown / 48);
        Loop.wake();
      }, 4000);
    }

    function hoursAt(e) {
      var r = dial.getBoundingClientRect();
      var a = Math.atan2(e.clientX - (r.left + r.width / 2), -(e.clientY - (r.top + r.height / 2)));
      if (a < 0) a += Math.PI * 2;
      return (a / (Math.PI * 2)) * 48;
    }

    function dragTo(e) {
      var h = hoursAt(e);
      // Stop at the ends instead of jumping from 48 back to 0.
      if (target > 36 && h < 12) h = 48;
      else if (target < 12 && h > 36) h = 0;
      setHours(h);
    }

    // On touch screens a finger that scrolls the page must not move the dial,
    // so a touch only counts once it moves sideways or lifts as a tap.
    var touchPending = false;

    function startDrag(e) {
      takeOver();
      dragging = true;
      dial.classList.add('is-dragging');
      try { dial.setPointerCapture(e.pointerId); } catch (err) { /* Older browsers: dragging still works inside the dial. */ }
    }

    dial.addEventListener('pointerdown', function (e) {
      if (e.button !== 0) return;
      if (e.pointerType === 'touch') {
        touchPending = { x: e.clientX, y: e.clientY };
        return;
      }
      startDrag(e);
      setHours(hoursAt(e));
    });

    dial.addEventListener('pointermove', function (e) {
      if (!dragging && touchPending) {
        var dx = Math.abs(e.clientX - touchPending.x);
        var dy = Math.abs(e.clientY - touchPending.y);
        if (dx < 8 || dx < dy) return;
        touchPending = false;
        startDrag(e);
      }
      if (dragging) dragTo(e);
    });

    function endDrag() {
      touchPending = false;
      if (!dragging) return;
      dragging = false;
      dial.classList.remove('is-dragging');
      scheduleResume();
    }

    dial.addEventListener('pointerup', function (e) {
      if (touchPending && !dragging) {
        takeOver();
        setHours(hoursAt(e));
        scheduleResume();
      }
      endDrag();
    });
    dial.addEventListener('pointercancel', endDrag);
    dial.addEventListener('lostpointercapture', endDrag);

    dial.addEventListener('keydown', function (e) {
      var steps = { ArrowRight: 1, ArrowUp: 1, ArrowLeft: -1, ArrowDown: -1, PageUp: 6, PageDown: -6 };
      var h = Math.round(target);
      if (steps[e.key]) h += steps[e.key];
      else if (e.key === 'Home') h = 0;
      else if (e.key === 'End') h = 48;
      else return;
      e.preventDefault();
      if (!manual) takeOver();
      setHours(h);
    });

    dial.addEventListener('focus', takeOver);
    dial.addEventListener('blur', scheduleResume);

    if (reduceMotion) return;

    watch(dial, function (isVisible) {
      visible = isVisible;
      if (visible) Loop.wake();
    });

    Loop.add(function (dt, now) {
      if (manual) {
        if (Math.abs(shown - target) < 0.02) {
          if (shown !== target) {
            shown = target;
            render(shown, shown >= 48);
          }
          return false;
        }
        shown = damp(shown, target, 12, dt);
        render(shown, shown >= 47.98);
        return true;
      }
      if (!visible || motionPaused || !body.classList.contains('is-loaded')) return false;
      if (start === null) start = now + 1500;
      var t = now - start;
      if (t < 0) return true;
      t %= cycle;
      if (t < build) {
        shown = 48 * easeInOutCubic(t / build);
        render(shown, false);
      } else if (t < build + hold) {
        shown = 48;
        render(48, true);
      } else {
        shown = 48 * (1 - easeInOutCubic((t - build - hold) / reset));
        render(shown, false, true);
      }
      return true;
    });
  }

  function initHeroDepth() {
    var hero = document.querySelector('.hero');
    if (!hero || !finePointer || reduceMotion) return;

    var mark = hero.querySelector('.dial__mark');
    var layers = $(hero).find('[data-depth]').map(function () {
      return { el: this, depth: parseFloat(this.getAttribute('data-depth')) || 0 };
    }).get();
    var target = { x: 0, y: 0 };
    var current = { x: 0, y: 0 };
    var inView = true;

    hero.addEventListener('pointermove', function (e) {
      target.x = (e.clientX / viewW - 0.5) * 2;
      target.y = (e.clientY / viewH - 0.5) * 2;
      Loop.wake();
    });
    hero.addEventListener('pointerleave', function () {
      target.x = 0;
      target.y = 0;
      Loop.wake();
    });
    watch(hero, function (visible) { inView = visible; });

    Loop.add(function (dt) {
      if (!inView) return false;
      current.x = damp(current.x, target.x, 5, dt);
      current.y = damp(current.y, target.y, 5, dt);
      for (var i = 0; i < layers.length; i++) {
        var layer = layers[i];
        var tilt = layer.el === mark
          ? ' rotateY(' + (current.x * 14).toFixed(2) + 'deg) rotateX(' + (-current.y * 10).toFixed(2) + 'deg)'
          : '';
        layer.el.style.transform = 'translate3d(' + (current.x * layer.depth).toFixed(2) + 'px,' + (current.y * layer.depth).toFixed(2) + 'px,0)' + tilt;
      }
      return Math.abs(current.x - target.x) + Math.abs(current.y - target.y) > 0.001;
    });
  }


  /* Marquee that speeds up and reverses with the scroll -------------------- */

  function initMarquee() {
    var viewport = document.querySelector('[data-marquee]');
    if (!viewport || reduceMotion) return;

    var track = viewport.querySelector('.marquee__track');
    var row = track.querySelector('.marquee__row');
    var width = row.offsetWidth;
    var x = 0;
    var skew = 0;
    var direction = 1;
    var inView = false;

    function measure() { width = row.offsetWidth || width; }
    $(window).on('resize', measure);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(measure);

    watch(viewport, function (visible) {
      inView = visible;
      if (visible) Loop.wake();
    });

    Loop.add(function (dt) {
      if (!inView || !width || motionPaused) return false;
      var v = marqueeVelocity;
      marqueeVelocity = 0;
      if (v > 0.5) direction = 1;
      else if (v < -0.5) direction = -1;
      var speed = 0.06 + Math.min(Math.abs(v) * 0.02, 0.9);
      x -= speed * dt * direction;
      if (x <= -width) x += width;
      if (x > 0) x -= width;
      skew = damp(skew, clamp(-v * 0.25, -8, 8), 8, dt);
      track.style.transform = 'translate3d(' + x.toFixed(2) + 'px,0,0)';
      viewport.style.transform = 'skewX(' + skew.toFixed(2) + 'deg)';
      return true;
    });
  }


  /* The offer: features light up the price card's checklist ---------------- */

  function initOffer() {
    var features = toArray(document.querySelectorAll('[data-feature]'));
    if (!features.length) return;
    var checks = toArray(document.querySelectorAll('[data-check]'));
    var highest = -1;

    function activate(index) {
      features.forEach(function (f) {
        f.classList.toggle('is-active', Number(f.getAttribute('data-feature')) === index);
      });
      if (index <= highest) return;
      // Each tick names the feature it belongs to; light every tick up to this one.
      var delay = 0;
      checks.forEach(function (check) {
        var n = Number(check.getAttribute('data-check'));
        if (n <= highest || n > index) return;
        (function (c, d) {
          setTimeout(function () { c.classList.add('is-on'); }, d);
        })(check, delay);
        delay += 90;
      });
      highest = index;
    }

    // On smaller screens the price card isn't sticky, so show every tick at once.
    if (!('IntersectionObserver' in window) || window.innerWidth < 1024) {
      checks.forEach(function (c) { c.classList.add('is-on'); });
      highest = features.length - 1;
      if (!('IntersectionObserver' in window)) return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) activate(Number(entry.target.getAttribute('data-feature')));
      });
    }, { rootMargin: '-45% 0px -45% 0px' });
    features.forEach(function (f) { io.observe(f); });
  }


  /* The 48-hour process: vertical scroll drives a horizontal track --------- */

  function initPan() {
    var pan = document.querySelector('[data-pan]');
    if (!pan) return;

    var viewport = pan.querySelector('.pan__viewport');
    var track = pan.querySelector('[data-pan-track]');
    var cards = toArray(track.children);
    var label = pan.querySelector('[data-pan-label]');
    var fill = pan.querySelector('[data-pan-fill]');
    var distance = 0;
    var enabled = false;
    var activeIndex = -1;

    function setActive(i) {
      if (i === activeIndex) return;
      activeIndex = i;
      cards.forEach(function (card, k) { card.classList.toggle('is-active', k === i); });
      if (label) label.textContent = cards[i].getAttribute('data-label');
    }

    function measure() {
      enabled = !reduceMotion && viewW >= 900;
      pan.classList.toggle('is-static', !enabled);
      // When the cards scroll sideways, keyboard users need to reach the scroller.
      if (enabled) {
        viewport.removeAttribute('tabindex');
        viewport.removeAttribute('role');
        viewport.removeAttribute('aria-label');
      } else {
        viewport.tabIndex = 0;
        viewport.setAttribute('role', 'region');
        viewport.setAttribute('aria-label', 'The six steps, scroll sideways to see them all');
      }
      if (!enabled) {
        pan.style.height = '';
        track.style.transform = '';
        return;
      }
      distance = Math.max(0, track.scrollWidth - viewW);
      pan.style.height = (distance + viewH) + 'px';
    }

    updatePan = function () {
      if (!enabled) return;
      var top = pan.getBoundingClientRect().top;
      var p = distance ? clamp(-top / distance, 0, 1) : 0;
      track.style.transform = 'translate3d(' + (-p * distance).toFixed(1) + 'px,0,0)';
      if (fill) fill.style.setProperty('--pp', p.toFixed(4));
      setActive(Math.round(p * (cards.length - 1)));
    };

    // On small screens the cards swipe sideways; keep the meter in step.
    viewport.addEventListener('scroll', function () {
      if (enabled) return;
      var max = viewport.scrollWidth - viewport.clientWidth;
      var p = max > 0 ? viewport.scrollLeft / max : 0;
      if (fill) fill.style.setProperty('--pp', p.toFixed(4));
      setActive(Math.round(p * (cards.length - 1)));
    }, { passive: true });

    measure();
    setActive(0);
    updatePan();
    $(window).on('resize', function () { measure(); updatePan(); });
  }


  /* Tabs: concept designs by industry ---------------------------------------- */

  function initTabs() {
    $('[data-tabs]').each(function () {
      var wrap = this;
      var tablist = wrap.querySelector('[role="tablist"]');
      var tabs = toArray(tablist.querySelectorAll('[role="tab"]'));
      var ink = tablist.querySelector('.tabs__ink');
      var urlEl = wrap.querySelector('[data-browser-url]');
      var current = 0;
      var timer = null;
      var touched = false;
      var inView = false;

      tabs.forEach(function (tab, i) { if (tab.getAttribute('aria-selected') === 'true') current = i; });

      function moveInk() {
        if (!ink) return;
        var tab = tabs[current];
        ink.style.setProperty('--ix', tab.offsetLeft + 'px');
        ink.style.setProperty('--iw', tab.offsetWidth + 'px');
      }

      function select(i, focus) {
        if (i === current) return;
        var oldPanel = document.getElementById(tabs[current].getAttribute('aria-controls'));
        var newPanel = document.getElementById(tabs[i].getAttribute('aria-controls'));
        tabs[current].setAttribute('aria-selected', 'false');
        tabs[current].tabIndex = -1;
        tabs[i].setAttribute('aria-selected', 'true');
        tabs[i].tabIndex = 0;
        if (focus) tabs[i].focus();
        current = i;
        moveInk();

        var tab = tabs[i];
        if (tab.offsetLeft < tablist.scrollLeft || tab.offsetLeft + tab.offsetWidth > tablist.scrollLeft + tablist.clientWidth) {
          tablist.scrollTo({ left: tab.offsetLeft - 24, behavior: reduceMotion ? 'auto' : 'smooth' });
        }

        oldPanel.classList.remove('is-active');
        newPanel.hidden = false;
        requestAnimationFrame(function () {
          requestAnimationFrame(function () { newPanel.classList.add('is-active'); });
        });
        setTimeout(function () {
          if (!oldPanel.classList.contains('is-active')) oldPanel.hidden = true;
        }, reduceMotion ? 0 : 650);
        if (urlEl && newPanel.getAttribute('data-url')) urlEl.textContent = newPanel.getAttribute('data-url');
      }

      function stop() { clearInterval(timer); timer = null; }
      function start() {
        if (reduceMotion || touched || timer || !inView) return;
        timer = setInterval(function () {
          if (!motionPaused) select((current + 1) % tabs.length);
        }, 4200);
      }

      tabs.forEach(function (tab, i) {
        tab.addEventListener('click', function () {
          touched = true;
          stop();
          select(i);
        });
      });

      tablist.addEventListener('keydown', function (e) {
        var next = current;
        if (e.key === 'ArrowRight') next = (current + 1) % tabs.length;
        else if (e.key === 'ArrowLeft') next = (current - 1 + tabs.length) % tabs.length;
        else if (e.key === 'Home') next = 0;
        else if (e.key === 'End') next = tabs.length - 1;
        else return;
        e.preventDefault();
        touched = true;
        stop();
        select(next, true);
      });

      wrap.addEventListener('pointerenter', stop);
      wrap.addEventListener('pointerleave', start);
      wrap.addEventListener('focusin', stop);
      watch(wrap, function (visible) {
        inView = visible;
        if (visible) start();
        else stop();
      }, { threshold: 0.35 });

      moveInk();
      $(window).on('resize', moveInk);
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveInk);
    });
  }


  /* Template versus custom slider ------------------------------------------ */

  function initCompareSlider() {
    $('[data-ba]').each(function () {
      var ba = this;
      var range = ba.querySelector('.ba__range');
      var handled = false;

      function set(value) { ba.style.setProperty('--pos', value + '%'); }

      range.addEventListener('input', function () {
        handled = true;
        set(range.value);
      });
      set(range.value);

      if (reduceMotion) return;

      // A small back-and-forth hint the first time it scrolls into view.
      var io = watch(ba, function (visible) {
        if (!visible) return;
        if (io) io.disconnect();
        setTimeout(function () {
          var begin = performance.now();
          var duration = 2200;
          (function step(now) {
            if (handled) return;
            var t = clamp((now - begin) / duration, 0, 1);
            var value = 50 + Math.sin(t * Math.PI * 2) * 22 * (1 - t);
            set(value.toFixed(2));
            range.value = value;
            if (t < 1) requestAnimationFrame(step);
            else { set(50); range.value = 50; }
          })(begin);
        }, 500);
      }, { threshold: 0.5 });
    });
  }


  /* Example WhatsApp conversation ------------------------------------------ */

  function initChat() {
    var chat = document.querySelector('[data-chat]');
    if (!chat) return;

    var msgs = toArray(chat.querySelectorAll('.msg'));
    var status = chat.querySelector('[data-chat-status]');

    function show(i) { if (msgs[i]) msgs[i].classList.add('is-shown'); }
    function typing(on) {
      if (!status) return;
      status.textContent = on ? 'typing…' : 'online';
      status.classList.toggle('is-typing', on);
    }

    if (reduceMotion) {
      msgs.forEach(function (m) { if (!m.classList.contains('msg--typing')) m.classList.add('is-shown'); });
      return;
    }

    var io = watch(chat, function (visible) {
      if (!visible) return;
      if (io) io.disconnect();
      [
        [200, function () { show(0); }],
        [900, function () { typing(true); }],
        [2000, function () { typing(false); show(1); }],
        [2900, function () { typing(true); show(2); }],
        [4500, function () { msgs[2].classList.remove('is-shown'); typing(false); show(3); }],
        [5600, function () { show(4); }]
      ].forEach(function (step) { setTimeout(step[1], step[0]); });
    }, { threshold: 0.45 });
  }


  /* Live clocks ------------------------------------------------------------ */

  function initClocks() {
    var list = document.querySelector('[data-clocks]');
    if (!list) return;

    var items = toArray(list.querySelectorAll('[data-tz]')).map(function (li) {
      var zone = li.getAttribute('data-tz');
      try {
        return {
          li: li,
          time: new Intl.DateTimeFormat(locale, { hour: 'numeric', minute: '2-digit', timeZone: zone }),
          hour: new Intl.DateTimeFormat('en-GB', { hour: 'numeric', hourCycle: 'h23', timeZone: zone })
        };
      } catch (e) {
        return null;
      }
    }).filter(Boolean);

    function partOfDay(h) {
      if (h < 5) return 'Night';
      if (h < 12) return 'Morning';
      if (h < 17) return 'Afternoon';
      if (h < 21) return 'Evening';
      return 'Night';
    }

    function tick() {
      var now = new Date();
      items.forEach(function (item) {
        var hour = '';
        var minute = '';
        var period = '';
        item.time.formatToParts(now).forEach(function (part) {
          if (part.type === 'hour') hour = part.value;
          else if (part.type === 'minute') minute = part.value;
          else if (part.type === 'dayPeriod') period = part.value;
        });
        var h = parseInt(item.hour.format(now), 10) % 24;
        item.li.querySelector('[data-time]').innerHTML = hour + '<span class="colon">:</span>' + minute + (period ? '<small>' + period + '</small>' : '');
        item.li.querySelector('[data-day]').textContent = partOfDay(h);
        item.li.querySelector('.clock__meta use').setAttribute('href', h >= 6 && h < 19 ? '#i-sun' : '#i-moon');
      });
    }

    tick();
    setInterval(tick, 15000);
  }


  /* Online store product slider -------------------------------------------- */

  function initStore() {
    var widget = document.querySelector('[data-store]');
    if (!widget) return;

    var range = widget.querySelector('input[type="range"]');
    var count = widget.querySelector('[data-store-count]');
    var shelf = widget.querySelector('[data-store-shelf]');
    var price = widget.querySelector('[data-store-price]');
    var slots = [];
    var more = document.createElement('p');
    var wasOver = null;

    for (var i = 0; i < 20; i++) {
      var slot = document.createElement('span');
      slot.className = 'slot';
      shelf.appendChild(slot);
      slots.push(slot);
    }
    more.className = 'store__more';
    shelf.appendChild(more);

    function update() {
      var n = parseInt(range.value, 10);
      var over = n > 20;
      count.textContent = n;
      range.setAttribute('aria-valuetext', n + (n === 1 ? ' product' : ' products'));
      range.style.setProperty('--fill', ((n - range.min) / (range.max - range.min) * 100).toFixed(2) + '%');
      slots.forEach(function (s, k) { s.classList.toggle('is-filled', k < n); });
      shelf.classList.toggle('is-over', over);
      more.hidden = !over;
      more.textContent = over ? '+' + (n - 20) + ' more products' : '';
      if (over !== wasOver) {
        price.innerHTML = over
          ? '<strong>Custom quote.</strong> Priced by the units you sell each month. We&rsquo;ll walk you through it on your free call.'
          : '<strong>$50 a month.</strong> Everything included.';
        wasOver = over;
      }
    }

    range.addEventListener('input', update);
    update();
  }


  /* Founder placeholder: particles that form the initials ------------------ */

  function initMonogram() {
    $('[data-monogram]').each(function () {
      var canvas = this;
      var figure = $(canvas).closest('.monogram')[0];
      var ctx = canvas.getContext('2d');
      if (!ctx) return;

      var text = canvas.getAttribute('data-monogram') || 'FW';
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      var width = 0;
      var height = 0;
      var particles = [];
      var pointer = { x: -9999, y: -9999 };
      var visible = false;
      var built = false;
      var colors = ['#35c2ef', '#1e8fe0', '#0479ce', '#cfe8ff'];

      function build() {
        var rect = canvas.getBoundingClientRect();
        width = Math.round(rect.width);
        height = Math.round(rect.height);
        if (!width || !height) return;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        var off = document.createElement('canvas');
        off.width = width;
        off.height = height;
        var o = off.getContext('2d');
        var size = Math.round(width * 0.34);
        o.fillStyle = '#fff';
        o.textAlign = 'center';
        o.textBaseline = 'middle';
        if ('fontStretch' in o) o.fontStretch = 'expanded';
        o.font = '800 ' + size + 'px Archivo, "Helvetica Neue", Arial, sans-serif';
        o.fillText(text, width / 2, height / 2 + size * 0.04);

        var data = o.getImageData(0, 0, width, height).data;
        var gap = Math.max(4, Math.round(width / 120));
        var previous = particles;
        particles = [];
        for (var y = 0; y < height; y += gap) {
          for (var x = 0; x < width; x += gap) {
            if (data[(y * width + x) * 4 + 3] > 128) {
              var from = previous[particles.length];
              particles.push({
                hx: x,
                hy: y,
                x: from ? from.x : Math.random() * width,
                y: from ? from.y : Math.random() * height,
                vx: 0,
                vy: 0,
                size: gap * (0.5 + Math.random() * 0.38),
                color: colors[(Math.random() * colors.length) | 0],
                phase: Math.random() * Math.PI * 2
              });
            }
          }
        }
        built = true;
        if (figure) figure.classList.add('is-running');
      }

      function draw(now) {
        ctx.clearRect(0, 0, width, height);
        for (var i = 0; i < particles.length; i++) {
          var p = particles[i];
          ctx.fillStyle = p.color;
          ctx.globalAlpha = 0.55 + 0.45 * Math.sin(now / 900 + p.phase) * 0.5 + 0.2;
          ctx.fillRect(p.x, p.y, p.size, p.size);
        }
        ctx.globalAlpha = 1;
      }

      function step(dt, now) {
        var radius = width * 0.16;
        var k = dt / 16.7;
        for (var i = 0; i < particles.length; i++) {
          var p = particles[i];
          var hx = p.hx + Math.sin(now / 1400 + p.phase) * 1.2;
          var hy = p.hy + Math.cos(now / 1600 + p.phase) * 1.2;
          var ax = (hx - p.x) * 0.045;
          var ay = (hy - p.y) * 0.045;
          var dx = p.x - pointer.x;
          var dy = p.y - pointer.y;
          var dist = Math.sqrt(dx * dx + dy * dy);
          if (dist < radius && dist > 0.01) {
            var force = (1 - dist / radius) * 5.5;
            ax += (dx / dist) * force;
            ay += (dy / dist) * force;
          }
          p.vx = (p.vx + ax * k) * Math.pow(0.84, k);
          p.vy = (p.vy + ay * k) * Math.pow(0.84, k);
          p.x += p.vx * k;
          p.y += p.vy * k;
        }
        draw(now);
      }

      function start() {
        var fontReady = document.fonts && document.fonts.load
          ? document.fonts.load('800 100px Archivo')
          : Promise.resolve();
        fontReady.catch(function () {}).then(function () {
          build();
          if (reduceMotion) {
            particles.forEach(function (p) { p.x = p.hx; p.y = p.hy; });
            draw(0);
            return;
          }
          Loop.wake();
        });
      }

      canvas.addEventListener('pointermove', function (e) {
        var r = canvas.getBoundingClientRect();
        pointer.x = e.clientX - r.left;
        pointer.y = e.clientY - r.top;
      });
      canvas.addEventListener('pointerleave', function () {
        pointer.x = -9999;
        pointer.y = -9999;
      });

      var started = false;
      watch(canvas, function (isVisible) {
        visible = isVisible;
        if (visible && !started) {
          started = true;
          start();
        }
        if (visible) Loop.wake();
      }, { rootMargin: '200px 0px' });

      if (!reduceMotion) {
        Loop.add(function (dt, now) {
          if (!visible || !built || motionPaused) return false;
          step(dt, now);
          return true;
        });
      }

      var resizeTimer = null;
      $(window).on('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
          if (!built) return;
          build();
          if (reduceMotion) {
            particles.forEach(function (p) { p.x = p.hx; p.y = p.hy; });
            draw(0);
          }
        }, 200);
      });
    });
  }


  /* "Pause animations" button in the footer --------------------------------- */

  function initMotionToggle() {
    var buttons = toArray(document.querySelectorAll('[data-motion-toggle]'));
    if (!buttons.length) return;
    if (reduceMotion) {
      // Motion is already off for this visitor, so the button isn't needed.
      buttons.forEach(function (b) { b.hidden = true; });
      return;
    }

    function set(paused, remember) {
      motionPaused = paused;
      root.classList.toggle('motion-paused', paused);
      buttons.forEach(function (b) { b.textContent = paused ? 'Play animations' : 'Pause animations'; });
      if (remember) {
        try { window.localStorage.setItem('fw-motion', paused ? 'paused' : 'on'); } catch (e) { /* Private mode: the choice lasts for this page only. */ }
      }
      if (!paused) Loop.wake();
    }

    var stored = null;
    try { stored = window.localStorage.getItem('fw-motion'); } catch (e) { stored = null; }
    buttons.forEach(function (b) {
      b.addEventListener('click', function () { set(!motionPaused, true); });
    });
    set(stored === 'paused', false);
  }


  /* Spotlight that follows the pointer inside cards ------------------------- */

  function initSpotlight() {
    if (!finePointer || reduceMotion) return;
    $('.value, .vs-card, .ccard, .bento__cell, .flow__step, .own__card, .group, .fact, .promise, .clock, .feature').addClass('spot');
    $(document).on('pointermove', '.spot', function (e) {
      var r = this.getBoundingClientRect();
      this.style.setProperty('--sx', (e.clientX - r.left).toFixed(0) + 'px');
      this.style.setProperty('--sy', (e.clientY - r.top).toFixed(0) + 'px');
    });
  }


  /* Pricing: website or online store --------------------------------------- */

  function initPlanToggle() {
    var toggle = document.querySelector('[data-plan-toggle]');
    if (!toggle) return;
    var tabs = toArray(toggle.querySelectorAll('[role="tab"]'));

    function select(index, focus) {
      tabs.forEach(function (tab, k) {
        var on = k === index;
        var panel = document.getElementById(tab.getAttribute('aria-controls'));
        tab.setAttribute('aria-selected', String(on));
        tab.tabIndex = on ? 0 : -1;
        panel.hidden = !on;
        panel.classList.toggle('is-active', on);
        if (on && focus) tab.focus();
      });
      toggle.classList.toggle('is-us', index === 1);
    }

    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { select(i); });
    });

    toggle.addEventListener('keydown', function (e) {
      var current = tabs[0].getAttribute('aria-selected') === 'true' ? 0 : 1;
      var next;
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') next = 1 - current;
      else if (e.key === 'Home') next = 0;
      else if (e.key === 'End') next = tabs.length - 1;
      else return;
      e.preventDefault();
      select(next, true);
    });
  }


  /* Compare: the real-cost calculator -------------------------------------- */

  function fillRange(range) {
    range.style.setProperty('--fill', ((range.value - range.min) / (range.max - range.min) * 100).toFixed(2) + '%');
  }

  function initCalculator() {
    var calc = document.querySelector('[data-calc]');
    if (!calc) return;

    var form = calc.querySelector('[data-calc-form]');
    var plan = calc.querySelector('#calc-plan');
    var build = calc.querySelector('#calc-build');
    var hours = calc.querySelector('#calc-hours');
    var rate = calc.querySelector('#calc-rate');
    var apps = calc.querySelector('#calc-apps');
    var out = {};
    var res = {};
    var money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
    var ourYear = 600;

    $(calc).find('[data-out]').each(function () { out[this.getAttribute('data-out')] = this; });
    $(calc).find('[data-res]').each(function () { res[this.getAttribute('data-res')] = this; });

    function update() {
      var platform = form.querySelector('input[name="platform"]:checked');
      var p = Math.max(0, parseFloat(plan.value) || 0);
      var b = Number(build.value);
      var h = Number(hours.value);
      var r = Number(rate.value);
      var a = Number(apps.value);

      out.build.textContent = money.format(b);
      out.hours.textContent = h + ' h';
      out.rate.textContent = money.format(r);
      out.apps.textContent = money.format(a);
      build.setAttribute('aria-valuetext', money.format(b));
      hours.setAttribute('aria-valuetext', h + (h === 1 ? ' hour' : ' hours'));
      rate.setAttribute('aria-valuetext', money.format(r) + ' an hour');
      apps.setAttribute('aria-valuetext', money.format(a) + ' a month');
      [build, hours, rate, apps].forEach(fillRange);

      var monthly = p + h * r + a;
      var year = monthly * 12 + b;
      var three = monthly * 36 + b;
      var max = Math.max(year, ourYear, 1);
      var save = year - ourYear;

      res.name.textContent = platform ? platform.getAttribute('data-name') : 'Website builder';
      res['them-year'].textContent = money.format(year);
      res['them-three'].textContent = money.format(three);
      res['them-bar'].style.setProperty('--w', (year / max).toFixed(4));
      res['us-bar'].style.setProperty('--w', (ourYear / max).toFixed(4));
      res.verdict.innerHTML = save > 0
        ? 'With FAST WEBS you keep <strong>' + money.format(save) + '</strong> in your first year, and you never touch an editor.'
        : 'With these numbers the software alone costs less, but you&rsquo;d still design, build and update the website yourself.';
    }

    form.addEventListener('submit', function (e) { e.preventDefault(); });
    $(form).on('change', 'input[name="platform"]', function () {
      plan.value = this.value;
      update();
    });
    $(form).on('input change', 'input:not([name="platform"])', update);
    update();
  }


  /* How it works: the journey timeline ------------------------------------- */

  function initJourney() {
    var list = document.querySelector('[data-journey]');
    if (!list) return;

    var steps = toArray(list.querySelectorAll('.jstep'));
    var fill = document.querySelector('[data-journey-clock] .clockface__fill');
    var label = document.querySelector('[data-journey-label]');
    var active = -1;

    function setActive(i) {
      if (i === active) return;
      active = i;
      steps.forEach(function (step, k) { step.classList.toggle('is-on', k <= i); });
      if (fill) fill.style.strokeDasharray = (steps[i].getAttribute('data-progress') || 0) + ' 100';
      if (label) label.textContent = steps[i].getAttribute('data-label');
    }

    scrollHooks.push(function () {
      var rect = list.getBoundingClientRect();
      var mid = viewH * 0.55;
      list.style.setProperty('--jp', clamp((mid - rect.top) / rect.height, 0, 1).toFixed(4));
      var index = 0;
      for (var k = 0; k < steps.length; k++) {
        if (steps[k].getBoundingClientRect().top < mid) index = k;
      }
      setActive(index);
    });
  }


  /* About: the manifesto lights up word by word ----------------------------- */

  function escapeHtml(text) {
    return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function initScrub() {
    if (reduceMotion) return;
    $('[data-scrub]').each(function () {
      var el = this;
      var words = el.textContent.trim().split(/\s+/);
      el.innerHTML = words.map(function (w) { return '<span class="sw">' + escapeHtml(w) + '</span>'; }).join(' ');
      var spans = toArray(el.querySelectorAll('.sw'));
      var lit = -1;

      scrollHooks.push(function () {
        var rect = el.getBoundingClientRect();
        var start = viewH * 0.85;
        var end = viewH * 0.35;
        var p = clamp((start - rect.top) / (rect.height + start - end), 0, 1);
        var n = Math.round(p * spans.length);
        if (n === lit) return;
        for (var i = 0; i < spans.length; i++) spans[i].classList.toggle('is-lit', i < n);
        lit = n;
      });
    });
  }


  /* Legal pages: highlight the section you are reading ---------------------- */

  function initToc() {
    var links = toArray(document.querySelectorAll('.legal__toc a'));
    if (!links.length || !('IntersectionObserver' in window)) return;
    var byId = {};
    links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        links.forEach(function (l) { l.classList.remove('is-active'); });
        if (byId[entry.target.id]) byId[entry.target.id].classList.add('is-active');
      });
    }, { rootMargin: '-20% 0px -70% 0px' });
    Object.keys(byId).forEach(function (id) {
      var heading = document.getElementById(id);
      if (heading) io.observe(heading);
    });
  }


  /* Form checks shared by the brief and contact forms ---------------------- */

  function addDescribedBy(field, id) {
    var ids = (field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
    if (ids.indexOf(id) < 0) {
      ids.push(id);
      field.setAttribute('aria-describedby', ids.join(' '));
    }
  }

  function showFieldError(field, message) {
    var errorId = field.id + '-error';
    var error = document.getElementById(errorId);
    if (message) {
      field.setAttribute('aria-invalid', 'true');
      if (error) {
        error.textContent = message;
        error.hidden = false;
        addDescribedBy(field, errorId);
      }
    } else {
      field.removeAttribute('aria-invalid');
      if (error) {
        error.textContent = '';
        error.hidden = true;
      }
    }
  }

  function checkField(field) {
    var value = (field.value || '').trim();
    var message = '';
    if (field.required && !value) message = field.getAttribute('data-error') || 'Fill in this field.';
    else if (value && field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) message = field.getAttribute('data-error');
    else if (value && field.type === 'tel' && value.replace(/\D/g, '').length < 7) message = field.getAttribute('data-error');
    showFieldError(field, message);
    return !message;
  }

  function initFieldChecks() {
    $(document).on('input change', '.field [aria-invalid="true"]', function () { checkField(this); });
  }

  // Checks every required field (and any optional phone number) in a form.
  // Returns the first field with a problem, or null when all is well.
  function firstInvalid(scope) {
    var firstBad = null;
    toArray(scope.querySelectorAll('[required], input[type="tel"], input[type="email"]')).forEach(function (f) {
      if (!checkField(f) && !firstBad) firstBad = f;
    });
    return firstBad;
  }

  function visitorTimeZone() {
    try { return (Intl.DateTimeFormat().resolvedOptions().timeZone || '').replace(/_/g, ' '); } catch (e) { return ''; }
  }


  /* Sending forms: send.php emails every form to the FAST WEBS inbox ------- */

  function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  // data is a FormData. Resolves with the server's reply, or rejects with an
  // Error whose userMessage (when the server sent one) explains the problem.
  function postForm(url, data, openedAt) {
    data.set('tz', visitorTimeZone());
    if (openedAt) data.set('elapsed', String(Math.round(Date.now() - openedAt)));
    return fetch(url, {
      method: 'POST',
      body: data,
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken() },
      credentials: 'same-origin'
    }).then(function (res) {
      return res.json().catch(function () { return null; }).then(function (reply) {
        if (res.ok && reply && reply.ok) return reply;
        var error = new Error('Form not sent');
        error.userMessage = reply && reply.message ? reply.message : '';
        throw error;
      });
    });
  }

  function sendError(error) {
    return (error && error.userMessage ? error.userMessage : 'We couldn’t send your message just now.') +
      ' Please try again, or email us at info@fastwebs.us.';
  }

  function setBusy(button, busy) {
    if (!button) return;
    button.disabled = busy;
    button.classList.toggle('is-busy', busy);
    button.setAttribute('aria-busy', busy ? 'true' : 'false');
  }

  function buttonText(el) {
    var label = el.querySelector('.roll__a') || el.querySelector('.btn__label') || el;
    return (label.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 80);
  }


  /* The inquiry popup: every call-to-action button opens it ----------------- */

  function initInquiry() {
    var dialog = document.querySelector('[data-inquiry-dialog]');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    var form = dialog.querySelector('[data-inquiry-form]');
    var title = dialog.querySelector('[data-inquiry-title]');
    var status = dialog.querySelector('[data-inquiry-status]');
    var submit = dialog.querySelector('[data-inquiry-submit]');
    var formView = dialog.querySelector('[data-inquiry-view="form"]');
    var doneView = dialog.querySelector('[data-inquiry-view="done"]');
    var doneEmail = dialog.querySelector('[data-inquiry-done-email]');
    var trigger = null;
    var openedAt = 0;
    var closing = 0;

    // Which heading and service each kind of button starts with.
    var presets = {
      consult: ['Book your free call', 'Luxury Website'],
      pricing: ['Get the Luxury Website', 'Luxury Website'],
      store: ['Talk to us about your online store', 'Online store'],
      general: ['Ask us anything', 'Not sure yet'],
      social: ['Get Social Media Management', 'Social Media Management – SMM'],
      seo: ['Get Search Engine Optimization', 'Search Engine Optimization – SEO'],
      security: ['Get Cybersecurity', 'Cybersecurity'],
      app: ['Plan your mobile app', 'Mobile Application Development']
    };

    function showView(name) {
      var done = name === 'done';
      formView.hidden = done;
      doneView.hidden = !done;
      dialog.setAttribute('aria-labelledby', done ? 'inquiry-done-title' : 'inquiry-title');
    }

    function open(key, from) {
      var preset = presets[key] || presets.consult;
      clearTimeout(closing);
      dialog.classList.remove('is-closing');
      trigger = from || null;
      title.textContent = preset[0];
      form.elements.namedItem('service').value = preset[1];
      form.elements.namedItem('cta').value = from ? buttonText(from) : preset[0];
      form.elements.namedItem('page').value = (document.title.split('|')[0] || '').trim() + ' (' + window.location.pathname + ')';
      status.textContent = '';
      status.classList.remove('is-error');
      showView('form');
      root.classList.add('dialog-open');
      if (!dialog.open) dialog.showModal();
      openedAt = Date.now();
      var nameField = form.elements.namedItem('name');
      var emailField = form.elements.namedItem('email');
      (nameField.value.trim() && !emailField.value.trim() ? emailField : nameField).focus();
    }

    function close() {
      if (!dialog.open) return;
      if (reduceMotion) {
        dialog.close();
        return;
      }
      dialog.classList.add('is-closing');
      closing = setTimeout(function () {
        dialog.classList.remove('is-closing');
        dialog.close();
      }, 220);
    }

    dialog.addEventListener('close', function () {
      root.classList.remove('dialog-open');
      if (trigger && document.body.contains(trigger) && trigger.offsetParent !== null) trigger.focus();
    });

    // Escape closes with the same soft exit as the close button.
    dialog.addEventListener('cancel', function (e) {
      e.preventDefault();
      close();
    });

    // A click on the dimmed backdrop (outside the panel) closes it too.
    dialog.addEventListener('click', function (e) {
      if (e.target === dialog) close();
    });

    $(dialog).on('click', '[data-inquiry-close]', close);

    $(document).on('click', '[data-inquiry]', function (e) {
      if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button > 0) return;
      e.preventDefault();
      open(this.getAttribute('data-inquiry'), this);
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var bad = firstInvalid(form);
      if (bad) {
        bad.focus();
        return;
      }
      setBusy(submit, true);
      status.classList.remove('is-error');
      status.textContent = 'Sending your request…';
      postForm(form.action, new FormData(form), openedAt).then(function () {
        doneEmail.textContent = form.elements.namedItem('email').value.trim();
        status.textContent = '';
        form.elements.namedItem('message').value = '';
        showView('done');
        doneView.focus();
      }).catch(function (error) {
        status.classList.add('is-error');
        status.textContent = sendError(error);
      }).then(function () {
        setBusy(submit, false);
      });
    });
  }


  /* Contact page: local times and the quick message form ------------------- */

  function initContact() {
    var zones = document.querySelector('[data-timezones]');
    if (zones) {
      var localEl = zones.querySelector('[data-tz-local]');
      var localName = zones.querySelector('[data-tz-local-name]');
      var studioEl = zones.querySelector('[data-tz-studio]');
      var zoneName = '';
      try { zoneName = Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch (e) { zoneName = ''; }
      var localFormat = new Intl.DateTimeFormat(locale, { hour: 'numeric', minute: '2-digit' });
      var studioFormat = new Intl.DateTimeFormat(locale, { hour: 'numeric', minute: '2-digit', timeZone: 'Asia/Karachi' });
      var tick = function () {
        var now = new Date();
        localEl.textContent = localFormat.format(now);
        studioEl.textContent = studioFormat.format(now);
      };
      if (localName) localName.textContent = zoneName.replace(/_/g, ' ');
      tick();
      setInterval(tick, 20000);
    }

    var form = document.querySelector('[data-contact-form]');
    if (!form) return;
    var note = form.querySelector('[data-contact-note]');
    var button = form.querySelector('button[type="submit"]');
    var startedAt = Date.now();

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var bad = firstInvalid(form);
      if (bad) {
        bad.focus();
        return;
      }
      var email = form.elements.namedItem('email').value.trim();
      setBusy(button, true);
      note.classList.remove('is-error', 'is-success');
      note.textContent = 'Sending your message…';
      postForm(form.action, new FormData(form), startedAt).then(function () {
        form.reset();
        note.classList.add('is-success');
        note.textContent = 'Thank you. Your message reached our team, and we’ll get back to you at ' + email + '.';
      }).catch(function (error) {
        note.classList.add('is-error');
        note.textContent = sendError(error);
      }).then(function () {
        setBusy(button, false);
      });
    });
  }


  /* Brief form: five steps, a review, then WhatsApp or email ---------------- */

  function initBrief() {
    var brief = document.querySelector('[data-brief]');
    if (!brief) return;

    var form = brief.querySelector('[data-brief-form]');
    var steps = toArray(form.querySelectorAll('[data-step]'));
    var indicators = toArray(brief.querySelectorAll('.brief__steps li'));
    var bar = brief.querySelector('[data-brief-bar]');
    var status = brief.querySelector('[data-brief-status]');
    var back = form.querySelector('[data-brief-back]');
    var next = form.querySelector('[data-brief-next]');
    var nextLabel = form.querySelector('[data-next-label]');
    var preview = form.querySelector('[data-brief-preview]');
    var done = brief.querySelector('[data-brief-done]');
    var doneEmail = brief.querySelector('[data-done-email]');
    var submitButton = form.querySelector('[data-brief-submit]');
    var sendErrorEl = form.querySelector('[data-brief-error]');
    var savedNote = brief.querySelector('[data-brief-saved]');
    var key = form.querySelector('.brief__key');
    // Step names come from the page, so the questionnaire can have any number of steps.
    var names = steps.slice(0, -1).map(function (step) {
      var legend = step.querySelector('.brief__legend');
      return step.getAttribute('data-step-name') || (legend ? legend.textContent.trim() : '');
    });
    var storageKey = 'fw-brief-v2';
    var current = 0;
    var fromReview = false; // set when Edit on the review jumps back to a step
    var startedAt = Date.now();
    var saveTimer = null;

    function store(action, value) {
      try {
        if (action === 'get') return JSON.parse(window.localStorage.getItem(storageKey) || 'null');
        if (action === 'set') window.localStorage.setItem(storageKey, JSON.stringify(value));
        if (action === 'clear') window.localStorage.removeItem(storageKey);
      } catch (e) {
        return null;
      }
      return null;
    }

    function collect() {
      var data = {};
      toArray(form.elements).forEach(function (el) {
        if (!el.name) return;
        if (el.type === 'radio') {
          if (el.checked) data[el.name] = el.value;
        } else if (el.type === 'checkbox') {
          data[el.name] = data[el.name] || [];
          if (el.checked) data[el.name].push(el.value);
        } else {
          data[el.name] = el.value;
        }
      });
      return data;
    }

    function restore(data) {
      toArray(form.elements).forEach(function (el) {
        if (!el.name || !Object.prototype.hasOwnProperty.call(data, el.name)) return;
        var value = data[el.name];
        if (el.type === 'radio') el.checked = el.value === value;
        else if (el.type === 'checkbox') el.checked = Array.isArray(value) && value.indexOf(el.value) > -1;
        else el.value = value;
      });
    }

    // Shows a follow-up question only when its answer is picked (a radio or a dropdown).
    function applyConditions() {
      toArray(form.querySelectorAll('[data-show-when]')).forEach(function (wrap) {
        var rule = wrap.getAttribute('data-show-when').split('=');
        var select = form.querySelector('select[name="' + rule[0] + '"]');
        var picked = select || form.querySelector('input[name="' + rule[0] + '"]:checked');
        wrap.hidden = !(picked && picked.value === rule[1]);
      });
    }

    // Chip groups with data-max stop accepting picks once the limit is reached.
    function applyLimits() {
      toArray(form.querySelectorAll('[data-max]')).forEach(function (group) {
        var max = parseInt(group.getAttribute('data-max'), 10);
        var boxes = toArray(group.querySelectorAll('input[type="checkbox"]'));
        var full = boxes.filter(function (b) { return b.checked; }).length >= max;
        boxes.forEach(function (b) {
          b.disabled = full && !b.checked;
          b.closest('.opt').classList.toggle('is-off', b.disabled);
        });
      });
    }

    function sections() {
      return names.map(function (title, k) {
        var step = steps[k];
        var rows = [];
        var seen = {};
        toArray(step.querySelectorAll('[name]')).forEach(function (el) {
          var condition = el.closest('[data-show-when]');
          if (condition && condition.hidden) return;
          var label = el.getAttribute('data-label');
          if (!label || seen[el.name]) return;
          seen[el.name] = true;
          var value;
          if (el.type === 'radio') {
            var picked = step.querySelector('input[name="' + el.name + '"]:checked');
            value = picked ? picked.value : '';
          } else if (el.type === 'checkbox') {
            value = toArray(step.querySelectorAll('input[name="' + el.name + '"]:checked')).map(function (c) { return c.value; }).join(', ');
          } else {
            value = el.value.trim();
          }
          if (value) rows.push([label, value]);
        });
        return { title: title, step: k, rows: rows };
      }).filter(function (s) { return s.rows.length; });
    }

    function buildPreview() {
      preview.innerHTML = '';
      sections().forEach(function (section) {
        var wrap = document.createElement('div');
        var head = document.createElement('div');
        var heading = document.createElement('h4');
        var edit = document.createElement('button');
        var list = document.createElement('dl');
        head.className = 'brief__preview-head';
        heading.textContent = section.title;
        edit.type = 'button';
        edit.className = 'textlink';
        edit.setAttribute('data-brief-goto', String(section.step));
        edit.innerHTML = 'Edit<span class="sr-only"> ' + escapeHtml(section.title) + '</span>';
        head.appendChild(heading);
        head.appendChild(edit);
        section.rows.forEach(function (row) {
          var dt = document.createElement('dt');
          var dd = document.createElement('dd');
          dt.textContent = row[0];
          dd.textContent = row[1];
          list.appendChild(dt);
          list.appendChild(dd);
        });
        wrap.appendChild(head);
        wrap.appendChild(list);
        preview.appendChild(wrap);
      });
    }

    function message(bold) {
      var mark = bold ? '*' : '';
      var lines = [mark + 'New website questionnaire' + mark, ''];
      sections().forEach(function (section) {
        lines.push(mark + section.title + mark);
        section.rows.forEach(function (row) {
          // Long answers go under their question so lists stay readable.
          if (row[1].indexOf('\n') > -1) lines.push(row[0] + ':', row[1]);
          else lines.push(row[0] + ': ' + row[1]);
        });
        lines.push('');
      });
      lines.push('Sent from fastwebs.us');
      return lines.join('\n');
    }

    function show(index, focus) {
      var review = index === steps.length - 1;
      current = index;
      steps.forEach(function (step, k) {
        step.hidden = k !== index;
        step.classList.toggle('is-active', k === index);
      });
      indicators.forEach(function (li, k) {
        li.classList.toggle('is-current', k === index);
        li.classList.toggle('is-done', k < index);
      });
      if (bar) bar.style.setProperty('--bp', ((index + 1) / steps.length).toFixed(3));
      back.hidden = index === 0;
      next.hidden = review;
      if (key) key.hidden = review;
      if (review) fromReview = false;
      nextLabel.textContent = fromReview ? 'Back to review' : index === steps.length - 2 ? 'Review your answers' : 'Continue';
      status.textContent = review ? 'Review: check your answers, then send them.' : 'Step ' + (index + 1) + ' of ' + names.length + ': ' + names[index];
      if (review) buildPreview();
      if (focus) {
        var target = review
          ? steps[index].querySelector('.brief__legend')
          : steps[index].querySelector('input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"]), select, textarea, input[type="radio"]:checked, input[type="radio"]');
        if (target) {
          if (review) target.setAttribute('tabindex', '-1');
          target.focus({ preventScroll: true });
        }
        if (brief.getBoundingClientRect().top < 70) scrollToElement(brief);
      }
    }

    function validateStep(index) {
      var step = steps[index];
      var firstBad = null;
      toArray(step.querySelectorAll('[required]')).forEach(function (f) {
        var condition = f.closest('[data-show-when]');
        if (condition && condition.hidden) return;
        if (!checkField(f) && !firstBad) firstBad = f;
      });
      toArray(step.querySelectorAll('[data-required-group]')).forEach(function (group) {
        var name = group.getAttribute('data-required-group');
        var picked = form.querySelector('input[name="' + name + '"]:checked');
        var error = document.getElementById('b-' + name + '-error');
        if (!picked) {
          if (error) {
            error.textContent = group.getAttribute('data-error');
            error.hidden = false;
            group.setAttribute('aria-describedby', error.id);
          }
          if (!firstBad) firstBad = group.querySelector('input');
        } else if (error) {
          error.textContent = '';
          error.hidden = true;
        }
      });
      if (firstBad) firstBad.focus();
      return !firstBad;
    }

    function save() {
      clearTimeout(saveTimer);
      saveTimer = setTimeout(function () { store('set', { data: collect() }); }, 300);
    }

    function clearErrors() {
      toArray(form.querySelectorAll('[aria-invalid]')).forEach(function (f) { showFieldError(f, ''); });
      toArray(form.querySelectorAll('.field__error')).forEach(function (e) { e.textContent = ''; e.hidden = true; });
    }

    // Sends the questionnaire to /inquiry, which saves it and emails the team.
    function send() {
      var data = collect();
      var payload = new FormData();
      var trap = form.elements.namedItem('company_website');
      payload.set('form', 'Website questionnaire');
      payload.set('name', data.name || '');
      payload.set('email', data.email || '');
      payload.set('phone', data.whatsapp || '');
      payload.set('business', data.business || '');
      payload.set('service', 'Luxury Website');
      payload.set('details', message(false));
      payload.set('answers', JSON.stringify(sections().map(function (section) {
        return {
          section: section.title,
          answers: section.rows.map(function (row) { return { question: row[0], answer: row[1] }; })
        };
      })));
      payload.set('cta', 'Send my questionnaire');
      payload.set('page', 'Website questionnaire (' + window.location.pathname + ')');
      payload.set('company_website', trap ? trap.value : '');
      return postForm(form.getAttribute('action'), payload, startedAt);
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!next.hidden) next.click();
    });

    next.addEventListener('click', function () {
      if (!validateStep(current)) return;
      show(fromReview ? steps.length - 1 : current + 1, true);
    });

    back.addEventListener('click', function () {
      fromReview = false;
      show(current - 1, true);
    });

    $(form).on('change', 'input[type="radio"], select', applyConditions);
    $(form).on('change', '[data-max] input', applyLimits);
    $(form).on('click', '[data-brief-goto]', function () {
      fromReview = true;
      show(parseInt(this.getAttribute('data-brief-goto'), 10), true);
    });
    $(form).on('change', '[data-required-group] input', function () {
      var group = $(this).closest('[data-required-group]')[0];
      var error = document.getElementById('b-' + group.getAttribute('data-required-group') + '-error');
      if (error) { error.textContent = ''; error.hidden = true; }
    });
    $(form).on('input change', save);

    $(form).on('click', '[data-brief-submit]', function () {
      var email = (collect().email || '').trim();
      sendErrorEl.hidden = true;
      sendErrorEl.textContent = '';
      setBusy(submitButton, true);
      status.textContent = 'Sending your questionnaire…';
      send().then(function () {
        store('clear');
        form.hidden = true;
        savedNote.hidden = true;
        done.hidden = false;
        doneEmail.textContent = email;
        indicators.forEach(function (li) {
          li.classList.remove('is-current');
          li.classList.add('is-done');
        });
        if (bar) bar.style.setProperty('--bp', '1');
        status.textContent = 'Your questionnaire reached our team.';
        done.focus();
      }).catch(function (error) {
        sendErrorEl.textContent = sendError(error);
        sendErrorEl.hidden = false;
        status.textContent = 'Your questionnaire wasn’t sent yet.';
      }).then(function () {
        setBusy(submitButton, false);
      });
    });

    function startOver() {
      form.reset();
      store('clear');
      clearErrors();
      applyConditions();
      applyLimits();
      form.hidden = false;
      savedNote.hidden = false;
      done.hidden = true;
      show(0, true);
    }

    brief.querySelector('[data-brief-new]').addEventListener('click', startOver);
    brief.querySelector('[data-brief-clear]').addEventListener('click', startOver);

    var saved = store('get');
    if (saved && saved.data) restore(saved.data);
    applyConditions();
    applyLimits();
    show(0, false);
  }


  /* Window size changes ---------------------------------------------------- */

  function initResize() {
    var timer = null;
    $(window).on('resize', function () {
      viewW = window.innerWidth;
      viewH = window.innerHeight;
      clearTimeout(timer);
      timer = setTimeout(function () {
        measureParallax();
        lastY = -1;
        Loop.wake();
      }, 150);
    });
    $(window).on('load', function () {
      measureParallax();
      lastY = -1;
      Loop.wake();
    });
  }


  /* Start ------------------------------------------------------------------ */

  /* Rolling link labels: a copy of the text rolls in on hover --------------- */

  function initRollLinks() {
    $('.nav__link, .footer__col a, a.btn .btn__label').each(function () {
      if (this.children.length) return;
      var text = this.textContent.trim();
      if (!text) return;
      var safe = escapeHtml(text);
      this.innerHTML = '<span class="roll"><span class="roll__a">' + safe + '</span><span class="roll__b" aria-hidden="true">' + safe + '</span></span>';
    });
  }


  /* Cursor ring: grows over links and shows a word where it helps ----------- */

  function initCursor() {
    var cursor = document.querySelector('.cursor');
    if (!cursor || !finePointer || reduceMotion) return;

    var label = cursor.querySelector('.cursor__label');
    var pos = { x: 0, y: 0, cx: 0, cy: 0, seen: false };
    var shownText = '';

    window.addEventListener('pointermove', function (e) {
      if (e.pointerType === 'touch') return;
      pos.x = e.clientX;
      pos.y = e.clientY;
      if (!pos.seen) {
        pos.seen = true;
        pos.cx = pos.x;
        pos.cy = pos.y;
        cursor.classList.add('is-ready');
      }
      Loop.wake();
    }, { passive: true });

    document.addEventListener('pointerover', function (e) {
      var t = e.target;
      if (!t || !t.closest) return;
      var labelled = t.closest('[data-cursor]');
      var text = labelled ? labelled.getAttribute('data-cursor') : '';
      var link = !text && t.closest('a, button, label, summary, select, [role="tab"], input[type="range"]');
      var field = t.closest('input:not([type="radio"]):not([type="checkbox"]):not([type="range"]), textarea, [data-cursor-hide]');
      cursor.classList.toggle('has-label', !!text);
      cursor.classList.toggle('is-link', !!link);
      cursor.classList.toggle('is-hidden', !!field);
      if (text && text !== shownText) label.textContent = text;
      shownText = text;
    });

    document.addEventListener('pointerdown', function () { cursor.classList.add('is-down'); });
    document.addEventListener('pointerup', function () { cursor.classList.remove('is-down'); });
    document.addEventListener('mouseout', function (e) {
      if (!e.relatedTarget) cursor.classList.add('is-hidden');
    });

    Loop.add(function (dt) {
      if (!pos.seen) return false;
      pos.cx = damp(pos.cx, pos.x, 20, dt);
      pos.cy = damp(pos.cy, pos.y, 20, dt);
      cursor.style.transform = 'translate3d(' + pos.cx.toFixed(1) + 'px,' + pos.cy.toFixed(1) + 'px,0)';
      return Math.abs(pos.cx - pos.x) + Math.abs(pos.cy - pos.y) > 0.3;
    });
  }


  /* Home: the problem map, agency vs builder vs FAST WEBS ------------------ */

  function initTrap() {
    var ui = document.querySelector('[data-trap]');
    if (!ui) return;

    var plot = ui.querySelector('[data-trap-plot]');
    var tabs = toArray(ui.querySelectorAll('[data-trap-tab]'));
    var order = tabs.map(function (tab) { return tab.getAttribute('data-trap-tab'); });
    var timers = [];
    var toured = false;

    function select(key, focus) {
      tabs.forEach(function (tab) {
        var on = tab.getAttribute('data-trap-tab') === key;
        var panel = document.getElementById(tab.getAttribute('aria-controls'));
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
        tab.tabIndex = on ? 0 : -1;
        panel.classList.toggle('is-off', !on);
        if (on) {
          panel.classList.remove('is-entering');
          void panel.offsetWidth;
          panel.classList.add('is-entering');
          if (focus) tab.focus();
        }
      });
      plot.setAttribute('data-active', key);
    }

    function stopTour() {
      toured = true;
      timers.forEach(clearTimeout);
      timers = [];
    }

    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () {
        stopTour();
        select(order[i]);
      });
      tab.addEventListener('keydown', function (e) {
        var next = null;
        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') next = (i + 1) % tabs.length;
        else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') next = (i - 1 + tabs.length) % tabs.length;
        else if (e.key === 'Home') next = 0;
        else if (e.key === 'End') next = tabs.length - 1;
        if (next === null) return;
        e.preventDefault();
        stopTour();
        select(order[next], true);
      });
    });

    $(plot).on('click', '[data-node]', function () {
      stopTour();
      select(this.getAttribute('data-node'));
    });

    select('agency');
    if (reduceMotion) return;

    // A short guided tour the first time the section is on screen:
    // agency, then builder, then FAST WEBS. Any click ends it.
    var io = watch(ui, function (visible) {
      if (!visible || toured) return;
      toured = true;
      if (io) io.disconnect();
      timers.push(setTimeout(function () { select('builder'); }, 2600));
      timers.push(setTimeout(function () { select('us'); }, 5400));
    }, { threshold: 0.5 });
  }


  /* Home: builder bills climb with each feature, FAST WEBS stays flat ------ */

  function initClimb() {
    var ui = document.querySelector('[data-climb]');
    if (!ui) return;

    var ns = 'http://www.w3.org/2000/svg';
    var boxes = toArray(ui.querySelectorAll('input[type="checkbox"]'));
    var path = ui.querySelector('[data-climb-path]');
    var area = ui.querySelector('[data-climb-area]');
    var endDot = ui.querySelector('[data-climb-end]');
    var stepsGroup = ui.querySelector('[data-climb-steps]');
    var themText = ui.querySelector('[data-climb-them]');
    var usText = ui.querySelector('[data-climb-us]');
    var themCard = ui.querySelector('.climb__read--them');
    var live = ui.querySelector('[data-climb-live]');

    var X0 = 40;
    var X1 = 600;
    var BASE = 270;
    var STEP = 30;
    var slots = boxes.length;
    var slotW = (X1 - X0) / (slots + 1);
    var rise = boxes.map(function () { return 0; });
    var goal = rise.slice();
    var latest = -1;
    var liveTimer = 0;
    var tourTimers = [];
    var userTouched = false;

    var dots = boxes.map(function () {
      var dot = document.createElementNS(ns, 'circle');
      dot.setAttribute('r', '3.5');
      dot.setAttribute('class', 'climb__dot');
      dot.style.opacity = '0';
      stepsGroup.appendChild(dot);
      return dot;
    });

    var pill = document.createElementNS(ns, 'g');
    var pillBg = document.createElementNS(ns, 'rect');
    var pillText = document.createElementNS(ns, 'text');
    pill.setAttribute('class', 'climb__pill');
    pillBg.setAttribute('rx', '11');
    pillBg.setAttribute('height', '22');
    pillText.setAttribute('dominant-baseline', 'central');
    pill.appendChild(pillBg);
    pill.appendChild(pillText);
    pill.style.opacity = '0';
    stepsGroup.appendChild(pill);

    function checkedList() {
      return boxes.filter(function (b) { return b.checked; });
    }

    function draw() {
      var y = BASE;
      var d = 'M' + X0 + ' ' + BASE;
      for (var k = 0; k < slots; k++) {
        var x = X0 + slotW * (k + 1);
        d += ' H' + x.toFixed(1);
        y -= STEP * rise[k];
        d += ' V' + y.toFixed(1);
        dots[k].setAttribute('cx', x.toFixed(1));
        dots[k].setAttribute('cy', y.toFixed(1));
        dots[k].style.opacity = rise[k].toFixed(2);
      }
      d += ' H' + X1;
      path.setAttribute('d', d);
      area.setAttribute('d', d + ' V300 H' + X0 + ' Z');
      endDot.setAttribute('cy', y.toFixed(1));

      if (latest < 0) {
        pill.style.opacity = '0';
        return;
      }
      var px = X0 + slotW * (latest + 1);
      var py = BASE;
      for (var j = 0; j <= latest; j++) py -= STEP * rise[j];
      var width = Math.ceil(pillText.getComputedTextLength ? pillText.getComputedTextLength() : 90) + 22;
      var left = Math.min(px + 10, X1 - width);
      pillBg.setAttribute('x', left.toFixed(1));
      pillBg.setAttribute('y', (py - 34).toFixed(1));
      pillBg.setAttribute('width', width);
      pillText.setAttribute('x', (left + 11).toFixed(1));
      pillText.setAttribute('y', (py - 23).toFixed(1));
      pill.style.opacity = rise[latest].toFixed(2);
    }

    function describe(changed) {
      var on = checkedList();
      var n = on.length;
      goal = boxes.map(function (b, k) { return k < n ? 1 : 0; });
      if (changed && changed.checked) {
        latest = on.indexOf(changed);
        pillText.textContent = '+ ' + changed.getAttribute('data-how');
      } else if (!n) {
        latest = -1;
      } else {
        latest = n - 1;
        pillText.textContent = '+ ' + on[n - 1].getAttribute('data-how');
      }
      themText.textContent = n ? '+ ' + n + ' extra cost' + (n === 1 ? '' : 's') : 'No extras yet';
      usText.textContent = n === 0 ? 'Everything included' : n === 1 ? 'Included at no extra cost' : 'All ' + n + ' included at no extra cost';
      themCard.classList.toggle('is-up', n > 0);
      clearTimeout(liveTimer);
      liveTimer = setTimeout(function () {
        live.textContent = n
          ? 'Website builder: from $15 a month plus ' + n + ' extra cost' + (n === 1 ? '' : 's') + '. FAST WEBS: $50 a month with ' + (n === 1 ? 'it' : 'all of them') + ' included.'
          : '';
      }, 600);
      if (reduceMotion) {
        rise = goal.slice();
        draw();
      } else {
        Loop.wake();
      }
    }

    boxes.forEach(function (box) {
      box.addEventListener('change', function (e) {
        if (e.isTrusted) {
          userTouched = true;
          tourTimers.forEach(clearTimeout);
        }
        describe(box);
      });
    });

    Loop.add(function (dt) {
      var busy = false;
      for (var k = 0; k < slots; k++) {
        if (Math.abs(rise[k] - goal[k]) > 0.002) {
          rise[k] = damp(rise[k], goal[k], 9, dt);
          busy = true;
        } else {
          rise[k] = goal[k];
        }
      }
      draw();
      return busy;
    });

    function tick(index) {
      if (userTouched) return;
      boxes[index].checked = true;
      describe(boxes[index]);
    }

    draw();
    // Show the idea once: three common needs switch on one after another.
    var starters = [0, 1, 3];
    if (reduceMotion) {
      starters.forEach(function (i) { boxes[i].checked = true; });
      describe(null);
      live.textContent = '';
      return;
    }
    var io = watch(ui, function (visible) {
      if (!visible || userTouched) return;
      if (io) io.disconnect();
      starters.forEach(function (index, step) {
        tourTimers.push(setTimeout(function () { tick(index); }, 500 + step * 750));
      });
    }, { threshold: 0.45 });
  }


  /* Home: the lens that shows what's built under the design ---------------- */

  function initXray() {
    var ui = document.querySelector('[data-xray]');
    if (!ui) return;

    var stage = ui.querySelector('[data-xray-stage]');
    var toggle = ui.querySelector('[data-xray-toggle]');
    var toggleText = toggle.querySelector('span');
    var keys = toArray(ui.querySelectorAll('[data-xray-target]'));
    var lens = { x: 0, y: 0, tx: 0, ty: 0 };
    var box = { w: 0, h: 0 };
    var mode = 'auto';
    var inView = false;
    var resumeTimer = 0;

    function measure() {
      var r = stage.getBoundingClientRect();
      box.w = r.width;
      box.h = r.height;
      stage.style.setProperty('--xr-base', Math.round(clamp(box.w * 0.13, 64, 132)) + 'px');
    }

    function place(x, y) {
      stage.style.setProperty('--lx', x.toFixed(1) + 'px');
      stage.style.setProperty('--ly', y.toFixed(1) + 'px');
    }

    function setActive(part) {
      keys.forEach(function (key) { key.classList.toggle('is-active', key.getAttribute('data-xray-target') === part); });
      toArray(stage.querySelectorAll('.xray__layer--code .xr')).forEach(function (el) {
        el.classList.toggle('is-target', !!part && el.classList.contains('xr-' + part));
      });
    }

    function setFull(on) {
      ui.classList.toggle('is-full', on);
      toggle.setAttribute('aria-pressed', on ? 'true' : 'false');
      toggleText.textContent = on ? 'Show the design again' : 'Show everything underneath';
    }

    function settle() {
      if (reduceMotion) {
        lens.x = lens.tx;
        lens.y = lens.ty;
        place(lens.x, lens.y);
      } else {
        Loop.wake();
      }
    }

    function resumeLater(delay) {
      clearTimeout(resumeTimer);
      if (reduceMotion) return;
      resumeTimer = setTimeout(function () {
        mode = 'auto';
        setActive(null);
        Loop.wake();
      }, delay);
    }

    function goTo(part) {
      var target = stage.querySelector('.xray__layer--code .xr-' + part);
      if (!target) return;
      var s = stage.getBoundingClientRect();
      var r = target.getBoundingClientRect();
      mode = 'target';
      lens.tx = r.left - s.left + r.width / 2;
      lens.ty = r.top - s.top + r.height / 2;
      setFull(false);
      setActive(part);
      settle();
      resumeLater(7000);
    }

    function pointTo(e) {
      var s = stage.getBoundingClientRect();
      mode = 'pointer';
      lens.tx = clamp(e.clientX - s.left, 0, s.width);
      lens.ty = clamp(e.clientY - s.top, 0, s.height);
      setActive(null);
      clearTimeout(resumeTimer);
      settle();
    }

    stage.addEventListener('pointermove', pointTo);
    stage.addEventListener('pointerdown', pointTo);
    stage.addEventListener('pointerleave', function () { resumeLater(2500); });

    keys.forEach(function (key) {
      var part = key.getAttribute('data-xray-target');
      key.addEventListener('click', function () { goTo(part); });
      if (finePointer) key.addEventListener('mouseenter', function () { goTo(part); });
    });

    toggle.addEventListener('click', function () {
      var on = toggle.getAttribute('aria-pressed') !== 'true';
      setFull(on);
      if (on) setActive(null);
    });

    measure();
    lens.x = lens.tx = box.w * 0.5;
    lens.y = lens.ty = box.h * 0.45;
    place(lens.x, lens.y);
    ui.classList.add('is-ready');

    window.addEventListener('resize', function () {
      measure();
      if (mode !== 'pointer') Loop.wake();
    });

    if (reduceMotion) {
      goTo('book');
      return;
    }

    watch(stage, function (visible) {
      inView = visible;
      if (visible) {
        measure();
        Loop.wake();
      }
    });

    // With nothing else going on, the lens drifts slowly across the page.
    Loop.add(function (dt, now) {
      if (!inView) return false;
      if (mode === 'auto') {
        if (motionPaused) return false;
        lens.tx = box.w * (0.5 + 0.32 * Math.sin(now * 0.00038));
        lens.ty = box.h * (0.5 + 0.28 * Math.sin(now * 0.00057 + 1.3));
      }
      lens.x = damp(lens.x, lens.tx, mode === 'pointer' ? 14 : 3.5, dt);
      lens.y = damp(lens.y, lens.ty, mode === 'pointer' ? 14 : 3.5, dt);
      place(lens.x, lens.y);
      return mode === 'auto' || Math.abs(lens.x - lens.tx) + Math.abs(lens.y - lens.ty) > 0.3;
    });
  }


  /* Services: the big type index with a preview that follows the pointer ---- */

  function initSvcIndex() {
    var list = document.querySelector('[data-svc-index]');
    var float = document.querySelector('[data-svc-float]');
    if (!list || !float) return;
    if (!finePointer || reduceMotion) {
      float.parentNode.removeChild(float);
      return;
    }

    document.body.appendChild(float);
    var panels = toArray(float.querySelectorAll('.svc-float__panel'));
    var p = { x: 0, y: 0, cx: 0, cy: 0, fresh: true };

    var activeRow = null;

    // The preview follows the pointer sideways but sits just above the row you
    // are on (or below it near the top of the screen), so it never covers it.
    function targetX() { return clamp(p.x - 130, 16, viewW - 276); }
    function targetY() {
      if (!activeRow) return p.y - 98;
      var r = activeRow.getBoundingClientRect();
      return r.top - 208 >= 12 ? r.top - 208 : r.bottom + 12;
    }

    $(list).on('pointerenter', '.svc-index__row', function () {
      activeRow = this;
      var i = Number(this.getAttribute('data-svc'));
      panels.forEach(function (panel, k) { panel.classList.toggle('is-active', k === i); });
      float.style.setProperty('--rot', (i % 2 ? 3 : -3) + 'deg');
    });

    list.addEventListener('pointerenter', function (e) {
      p.x = e.clientX;
      p.y = e.clientY;
      var under = document.elementFromPoint(e.clientX, e.clientY);
      var row = under && under.closest ? under.closest('.svc-index__row') : null;
      if (row) activeRow = row;
      if (p.fresh) {
        p.cx = targetX();
        p.cy = targetY();
        p.fresh = false;
      }
      float.classList.add('is-on');
      Loop.wake();
    });

    list.addEventListener('pointermove', function (e) {
      p.x = e.clientX;
      p.y = e.clientY;
      Loop.wake();
    });

    list.addEventListener('pointerleave', function () {
      float.classList.remove('is-on');
      p.fresh = true;
    });

    Loop.add(function (dt) {
      if (!float.classList.contains('is-on')) return false;
      var tx = targetX();
      var ty = targetY();
      p.cx = damp(p.cx, tx, 9, dt);
      p.cy = damp(p.cy, ty, 9, dt);
      float.style.transform = 'translate3d(' + p.cx.toFixed(1) + 'px,' + p.cy.toFixed(1) + 'px,0)';
      return Math.abs(p.cx - tx) + Math.abs(p.cy - ty) > 0.3;
    });
  }


  /* Pricing: the membership card that tilts and flips ---------------------- */

  function initMember() {
    var card = document.querySelector('[data-member]');
    if (!card) return;
    var button = document.querySelector('[data-member-flip]');
    var buttonText = button ? button.querySelector('span') : null;

    function flip() {
      var on = !card.classList.contains('is-flipped');
      card.classList.toggle('is-flipped', on);
      if (button) button.setAttribute('aria-pressed', on ? 'true' : 'false');
      if (buttonText) buttonText.textContent = on ? 'Flip it back' : 'Flip the card';
    }

    card.addEventListener('click', flip);
    if (button) button.addEventListener('click', flip);

    if (!finePointer || reduceMotion) return;

    var frame = 0;
    var last = null;

    function tilt() {
      frame = 0;
      if (!last) return;
      var r = card.getBoundingClientRect();
      var px = clamp((last.clientX - r.left) / r.width, 0, 1);
      var py = clamp((last.clientY - r.top) / r.height, 0, 1);
      card.style.transform = 'rotateX(' + ((0.5 - py) * 14).toFixed(2) + 'deg) rotateY(' + ((px - 0.5) * 18).toFixed(2) + 'deg)';
      card.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
      card.style.setProperty('--my', (py * 100).toFixed(1) + '%');
    }

    card.addEventListener('pointerenter', function () { card.classList.add('is-tracking'); });
    card.addEventListener('pointermove', function (e) {
      last = e;
      if (!frame) frame = requestAnimationFrame(tilt);
    });
    card.addEventListener('pointerleave', function () {
      cancelAnimationFrame(frame);
      frame = 0;
      last = null;
      card.classList.remove('is-tracking');
      card.style.transform = '';
      card.style.removeProperty('--mx');
      card.style.removeProperty('--my');
    });
  }


  /* Page load: a short branded intro on the first page of a visit ---------- */

  function startIntro() {
    if (reduceMotion) {
      root.classList.remove('intro');
      body.classList.add('is-loaded');
      return;
    }
    if (root.classList.contains('intro')) {
      setTimeout(function () { root.classList.add('intro-out'); }, 1250);
      setTimeout(function () { body.classList.add('is-loaded'); }, 1500);
      setTimeout(function () { root.classList.remove('intro', 'intro-out'); }, 2400);
      return;
    }
    setTimeout(function () {
      requestAnimationFrame(function () { body.classList.add('is-loaded'); });
    }, 80);
  }

  $(function () {
    wireContacts();
    initMotionToggle();
    fillDates();
    splitHeadings();
    initReveal();
    initCounters();
    initSmoothScroll();
    initAnchors();
    initScrollEffects();
    initMenu();
    initPointerEffects();
    measureParallax();
    initDial();
    initHeroDepth();
    initMarquee();
    initTrap();
    initClimb();
    initXray();
    initOffer();
    initPan();
    initTabs();
    initCompareSlider();
    initChat();
    initClocks();
    initStore();
    initMonogram();
    initSpotlight();
    initPlanToggle();
    initCalculator();
    initJourney();
    initScrub();
    initToc();
    initFieldChecks();
    initContact();
    initBrief();
    initInquiry();
    initResize();
    initRollLinks();
    initCursor();
    initSvcIndex();
    initMember();
    startIntro();
    Loop.wake();
  });

})(jQuery);
