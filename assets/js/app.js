/**
 * SHEILD — Client-side Enhancements
 * Responsive single-tree navbar, scrollspy, accessible native <dialog> modals,
 * and post-interaction form validation synced with PHP endpoint.
 */

// 1. Conditionally load popover polyfill only if native support is missing
if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
  import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js').catch(() => {
    // Graceful no-op offline; menu remains reachable in flow if needed
  });
}

/* ==========================================================================
   1. Responsive Navigation Measurement & Sticky Elevation
   ========================================================================== */
function initNavbar() {
  const header = document.getElementById('site-header');
  const inner = header?.querySelector('.header-inner');
  const menu = document.getElementById('site-menu');
  if (!header || !inner || !menu) return;

  let lastMeasuredWidth = 0;

  const updateNavLayout = () => {
    const currentWidth = header.clientWidth;
    const isCurrentlyWide = header.classList.contains('is-wide');

    // Avoid thrashing when already collapsed unless header grew
    if (!isCurrentlyWide && currentWidth <= lastMeasuredWidth && lastMeasuredWidth !== 0) {
      return;
    }

    const wasOpen = !isCurrentlyWide && menu.matches(':popover-open');
    if (wasOpen && typeof menu.hidePopover === 'function') {
      try {
        menu.hidePopover();
      } catch {
        // Ignore if polyfill not ready
      }
    }

    header.classList.add('is-measuring');
    header.classList.add('is-wide');
    menu.removeAttribute('popover');

    const fitsInline = inner.scrollWidth <= inner.clientWidth;
    lastMeasuredWidth = currentWidth;

    if (fitsInline) {
      header.classList.add('is-wide');
      menu.removeAttribute('popover');
    } else {
      header.classList.remove('is-wide');
      menu.setAttribute('popover', 'auto');
      if (wasOpen && typeof menu.showPopover === 'function') {
        try {
          menu.showPopover();
        } catch {
          // Ignore if polyfill not ready
        }
      }
    }

    requestAnimationFrame(() => {
      header.classList.remove('is-measuring');
    });
  };

  // Close mobile popover when navigating to an anchor section
  menu.addEventListener('click', (event) => {
    const link = event.target.closest('a[href^="#"]');
    if (!link) return;
    if (!header.classList.contains('is-wide') && menu.matches(':popover-open')) {
      try {
        menu.hidePopover();
      } catch {
        // Ignore
      }
    }
  });

  if (typeof ResizeObserver !== 'undefined') {
    const ro = new ResizeObserver(() => updateNavLayout());
    ro.observe(header);
    ro.observe(menu);
  } else {
    window.addEventListener('resize', updateNavLayout, { passive: true });
  }

  if (document.fonts?.ready) {
    document.fonts.ready.then(updateNavLayout);
  }
  updateNavLayout();

  // Sticky header elevation state
  const updateScrollShadow = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 12);
  };
  window.addEventListener('scroll', updateScrollShadow, { passive: true });
  updateScrollShadow();
}

/* ==========================================================================
   2. Scrollspy (Native scroll-target-group + IntersectionObserver fallback)
   ========================================================================== */
function initScrollspy() {
  const navLinks = Array.from(document.querySelectorAll('.nav-links a[href^="#"]'));
  if (!navLinks.length) return;

  if (CSS.supports('scroll-target-group: auto')) {
    const syncAriaCurrent = () => {
      const currentLink = document.querySelector('.nav-links a:target-current');
      navLinks.forEach((link) => {
        link.setAttribute('aria-current', link === currentLink ? 'true' : 'false');
      });
    };
    syncAriaCurrent();
    document.addEventListener('scrollend', syncAriaCurrent);
    return;
  }

  const sections = navLinks
    .map((link) => document.querySelector(link.getAttribute('href')))
    .filter(Boolean);

  if (!sections.length) return;

  const setActive = (activeId) => {
    navLinks.forEach((link) => {
      const isActive = link.getAttribute('href') === `#${activeId}`;
      link.classList.toggle('target-current', isActive);
      link.setAttribute('aria-current', isActive ? 'true' : 'false');
    });
  };

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          setActive(entry.target.id);
        }
      });
    },
    { rootMargin: '-45% 0px -45% 0px', threshold: 0 }
  );

  sections.forEach((section) => observer.observe(section));
}

/* ==========================================================================
   3. Accessible Native <dialog> Modals for Safety Tips & Know Your Rights
   ========================================================================== */
function initModals() {
  const dialog = document.getElementById('sheild-modal');
  const dataEl = document.getElementById('sheild-modal-data');
  if (!dialog || !dataEl) return;

  let modalData = { safety: {}, rights: {} };
  try {
    modalData = JSON.parse(dataEl.textContent || '{}');
  } catch {
    return;
  }

  const badgeEl = document.getElementById('dialog-badge');
  const titleEl = document.getElementById('dialog-title');
  const subtitleEl = document.getElementById('dialog-subtitle');
  const overviewEl = document.getElementById('dialog-overview');
  const listHeadingEl = document.getElementById('dialog-list-heading');
  const listEl = document.getElementById('dialog-list');
  const disclaimerEl = document.getElementById('dialog-disclaimer');
  const helpLink = document.getElementById('dialog-help-link');

  const openInfoModal = (type, id) => {
    const entry = modalData[type]?.[id];
    if (!entry) return;

    badgeEl.textContent = entry.badge || '';
    titleEl.textContent = entry.title || '';
    subtitleEl.textContent = entry.subtitle || '';
    overviewEl.textContent = entry.body || '';
    listHeadingEl.textContent = entry.listHeading || '';

    listEl.replaceChildren();
    (entry.items || []).forEach((itemText) => {
      const li = document.createElement('li');
      li.textContent = itemText;
      listEl.append(li);
    });

    if (entry.disclaimer) {
      disclaimerEl.textContent = entry.disclaimer;
      disclaimerEl.hidden = false;
    } else {
      disclaimerEl.textContent = '';
      disclaimerEl.hidden = true;
    }

    dialog.showModal();
  };

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-modal-type][data-modal-id]');
    if (!trigger) return;
    openInfoModal(trigger.dataset.modalType, trigger.dataset.modalId);
  });

  if (helpLink) {
    helpLink.addEventListener('click', () => {
      dialog.close();
    });
  }

  dialog.addEventListener('close', () => {
    dialog.returnValue = '';
  });

  // Fallback light-dismiss when <dialog closedby="any"> is unsupported
  if (!('closedBy' in HTMLDialogElement.prototype)) {
    const outside = (e) => {
      const r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    let pressedOutside = false;
    dialog.addEventListener('pointerdown', (e) => {
      pressedOutside = outside(e);
    });
    dialog.addEventListener('pointerup', (e) => {
      if (pressedOutside && outside(e)) dialog.close();
    });
  }
}

/* ==========================================================================
   4. Accessible Form Validation & Local PHP Demo Submission
   ========================================================================== */
function initContactForm() {
  const form = document.getElementById('sheild-contact-form');
  const submitBtn = document.getElementById('contact-submit-btn');
  const feedback = document.getElementById('contact-feedback');
  if (!form || !submitBtn || !feedback) return;

  const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
  const dirtyState = new WeakMap();
  const flagged = new WeakSet();
  const announced = new WeakSet();

  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.classList.add('visually-hidden');
  document.body.append(announcer);
  let announceTimer;
  let announcedField;

  const spokenText = (node) => {
    const copy = node.cloneNode(true);
    copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
    copy.querySelectorAll('[role="img"][aria-label]').forEach((n) => n.replaceWith(`${n.getAttribute('aria-label')}: `));
    return copy.textContent.replace(/\s+/g, ' ').trim();
  };

  const linkError = (el, shown) => {
    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const announceError = (el) => {
    const errorEl = document.getElementById(el.dataset.error);
    if (!errorEl) return;
    const label = el.labels?.[0] ? `${spokenText(el.labels[0])}: ` : '';
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announcedField = el;
    announceTimer = setTimeout(() => {
      announcer.textContent = label + spokenText(errorEl);
    }, 500);
  };

  const isFieldInvalid = (el) => {
    if (supportsUserInvalid) return el.matches(':user-invalid');
    return el.classList.contains('user-invalid-fallback');
  };

  const syncAria = (el, shouldAnnounce = false) => {
    if (!el.matches?.('input, select, textarea') || el.name === 'website') return;
    const invalid = isFieldInvalid(el);
    if (invalid) {
      if (shouldAnnounce && !announced.has(el)) {
        announceError(el);
        announced.add(el);
      }
      el.setAttribute('aria-invalid', 'true');
      linkError(el, true);
      flagged.add(el);
    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
      el.setAttribute('aria-invalid', 'false');
      linkError(el, false);
      flagged.delete(el);
      announced.delete(el);
      if (announcedField === el) {
        clearTimeout(announceTimer);
        announcer.textContent = '';
      }
    }
  };

  // Fallback state tracking when :user-invalid is unavailable
  if (!supportsUserInvalid) {
    const updateFallback = (input) => {
      const valid = input.validity.valid;
      input.classList.toggle('user-invalid-fallback', !valid);
      input.classList.toggle('user-valid-fallback', valid);
      syncAria(input, true);
    };

    form.addEventListener('input', (e) => {
      const input = e.target;
      if (!input.checkValidity) return;
      const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
      state.hasInteracted = true;
      dirtyState.set(input, state);
      if (state.hasBlurred) updateFallback(input);
    });

    form.addEventListener('change', (e) => {
      const input = e.target;
      if (!input.checkValidity) return;
      const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
      state.hasInteracted = true;
      dirtyState.set(input, state);
      if (state.hasBlurred || input.tagName === 'SELECT') updateFallback(input);
    });

    form.addEventListener('blur', (e) => {
      const input = e.target;
      if (!input.checkValidity) return;
      const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
      state.hasBlurred = true;
      dirtyState.set(input, state);
      if (state.hasInteracted) updateFallback(input);
    }, true);
  } else {
    form.addEventListener('blur', (e) => syncAria(e.target, true), true);
    form.addEventListener('input', (e) => {
      if (e.target.hasAttribute('aria-invalid')) syncAria(e.target);
    });
    form.addEventListener('change', (e) => syncAria(e.target, true), true);
  }

  form.addEventListener('invalid', (e) => {
    const input = e.target;
    if (!supportsUserInvalid && input.checkValidity) {
      dirtyState.set(input, { hasInteracted: true, hasBlurred: true });
      input.classList.add('user-invalid-fallback');
      input.classList.remove('user-valid-fallback');
    }
    announced.add(input);
    syncAria(input);
  }, true);

  form.addEventListener('reset', () => {
    setTimeout(() => {
      [...form.elements].forEach((el) => {
        dirtyState.delete(el);
        el.classList.remove('user-invalid-fallback', 'user-valid-fallback');
        syncAria(el);
      });
    });
  });

  const showFeedback = (ok, message) => {
    feedback.hidden = false;
    feedback.classList.toggle('is-success', ok);
    feedback.classList.toggle('is-error', !ok);
    feedback.textContent = message;
  };

  let isSubmitting = false;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (isSubmitting) return;

    feedback.hidden = true;

    // Trigger native/fallback validity check and focus first failing control
    const controls = [...form.querySelectorAll('input:not([type="hidden"]):not([name="website"]), select, textarea')];
    let firstInvalid = null;

    controls.forEach((control) => {
      if (!control.checkValidity()) {
        if (!supportsUserInvalid) {
          control.classList.add('user-invalid-fallback');
          control.classList.remove('user-valid-fallback');
        }
        syncAria(control);
        if (!firstInvalid) firstInvalid = control;
      }
    });

    if (firstInvalid) {
      firstInvalid.focus();
      showFeedback(false, 'Please correct the highlighted fields before submitting.');
      return;
    }

    isSubmitting = true;
    submitBtn.setAttribute('aria-disabled', 'true');

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json' },
      });
      const result = await response.json();

      if (response.ok && result.ok) {
        showFeedback(true, result.message);
        form.reset();
      } else {
        showFeedback(false, result.message || 'Unable to validate the form right now.');
      }
    } catch {
      // Clear fallback if opened without PHP server or offline
      showFeedback(
        true,
        'Demonstration Complete: Your inputs passed browser validation. Because no live email backend is connected, this message was not transmitted. In an emergency, call 112 or 181.'
      );
      form.reset();
    } finally {
      isSubmitting = false;
      submitBtn.removeAttribute('aria-disabled');
    }
  });
}

/* ==========================================================================
   Initialize All Modules
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initScrollspy();
  initModals();
  initContactForm();
});
