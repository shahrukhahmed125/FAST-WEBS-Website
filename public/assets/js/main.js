/* FAST WEBS: site motion and forms. jQuery 3.7.1 is loaded before this file. */
(function ($) {
  'use strict';

  var root = document.documentElement;
  var body = document.body;
  var locale = navigator.language || 'en-US';
  var motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  var reduceMotion = motionQuery.matches;

  window.FWReady = true;

  function toArray(list) { return Array.prototype.slice.call(list || []); }

  function scrollToElement(el) {
    var top = el.getBoundingClientRect().top + window.pageYOffset - 100;
    window.scrollTo({ top: Math.max(0, top), behavior: reduceMotion ? 'auto' : 'smooth' });
  }


  /* Intro: hero items rise in order once the page has loaded --------------- */

  function initIntro() {
    toArray(document.querySelectorAll('[data-intro]')).forEach(function (el, i) {
      el.style.setProperty('--id', (0.08 + i * 0.09).toFixed(2) + 's');
    });
    requestAnimationFrame(function () {
      requestAnimationFrame(function () { root.classList.add('is-loaded'); });
    });
  }


  /* Reveal on scroll ---------------------------------------------------------- */

  function initReveal() {
    var items = toArray(document.querySelectorAll('[data-reveal]'));
    if (!items.length) return;
    if (reduceMotion || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-in'); });
      return;
    }
    // Items that share a parent arrive one after another.
    items.forEach(function (el) {
      var siblings = toArray(el.parentNode.children).filter(function (s) { return s.hasAttribute('data-reveal'); });
      var index = siblings.indexOf(el);
      if (index > 0) el.style.setProperty('--rd', Math.min(index * 0.08, 0.4).toFixed(2) + 's');
    });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    items.forEach(function (el) { io.observe(el); });
  }


  /* Navigation: solid island after the top, and the full-screen menu --------- */

  function initNav() {
    var nav = document.querySelector('[data-nav]');
    if (!nav) return;

    if ('IntersectionObserver' in window) {
      var sentinel = document.createElement('div');
      sentinel.setAttribute('aria-hidden', 'true');
      sentinel.style.cssText = 'position:absolute;top:0;left:0;width:1px;height:80px;pointer-events:none;';
      body.insertBefore(sentinel, body.firstChild);
      new IntersectionObserver(function (entries) {
        nav.classList.toggle('is-scrolled', !entries[0].isIntersecting);
      }).observe(sentinel);
    }

    var toggle = nav.querySelector('[data-menu-toggle]');
    var menu = document.querySelector('[data-menu]');
    if (!toggle || !menu) return;
    var label = toggle.querySelector('[data-menu-label]');
    var hideTimer = 0;

    function setOpen(open) {
      clearTimeout(hideTimer);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (label) label.textContent = open ? 'Close the menu' : 'Open the menu';
      root.classList.toggle('menu-open', open);
      if (open) {
        menu.hidden = false;
        requestAnimationFrame(function () {
          requestAnimationFrame(function () { menu.classList.add('is-open'); });
        });
        var first = menu.querySelector('a');
        if (first) first.focus({ preventScroll: true });
      } else {
        menu.classList.remove('is-open');
        hideTimer = setTimeout(function () { menu.hidden = true; }, reduceMotion ? 0 : 420);
      }
    }

    toggle.addEventListener('click', function () {
      setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', function (e) {
      if (toggle.getAttribute('aria-expanded') !== 'true') return;
      if (e.key === 'Escape') {
        setOpen(false);
        toggle.focus();
        return;
      }
      if (e.key !== 'Tab') return;
      // Keep focus inside the menu and its toggle while it is open.
      var focusables = [toggle].concat(toArray(menu.querySelectorAll('a, button')));
      var at = focusables.indexOf(document.activeElement);
      if (e.shiftKey && at <= 0) {
        e.preventDefault();
        focusables[focusables.length - 1].focus();
      } else if (!e.shiftKey && at === focusables.length - 1) {
        e.preventDefault();
        focusables[0].focus();
      }
    });

    $(menu).on('click', 'a', function () { setOpen(false); });

    window.matchMedia('(min-width: 1101px)').addEventListener('change', function (e) {
      if (e.matches) setOpen(false);
    });
  }


  /* "You could be live by ...": two days from now, in the visitor's time ---- */

  function initGoLive() {
    var targets = toArray(document.querySelectorAll('[data-golive]'));
    if (!targets.length) return;
    var when = new Date(Date.now() + 48 * 3600 * 1000);
    var text;
    try {
      var day = new Intl.DateTimeFormat(locale, { weekday: 'long' }).format(when);
      var time = new Intl.DateTimeFormat(locale, { hour: 'numeric', minute: '2-digit' }).format(when);
      // Before 8 AM a clock time reads like a machine wrote it, so say the morning instead.
      text = when.getHours() < 8 ? day + ' morning' : day + ' at ' + time;
    } catch (e) {
      return;
    }
    targets.forEach(function (el) { el.textContent = text; });
  }


  function escapeHtml(text) {
    return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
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
      consult: ['Book your call', 'Custom website'],
      pricing: ['Start your website', 'Custom website'],
      general: ['Ask us anything', 'Not sure yet'],
      social: ['Get a quote for social media', 'Social Media Management – SMM'],
      seo: ['Get a quote for SEO', 'Search Engine Optimization – SEO'],
      app: ['Get a quote for your app', 'Mobile Application Development']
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
      var preset_message = from && from.getAttribute('data-inquiry-message');
      if (preset_message) form.elements.namedItem('message').value = preset_message;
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
      payload.set('service', 'Custom website');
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

  $(function () {
    initIntro();
    initReveal();
    initNav();
    initGoLive();
    initToc();
    initFieldChecks();
    initInquiry();
    initContact();
    initBrief();
  });
})(jQuery);
