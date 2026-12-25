/**
 * Hosting 101 — Core UI & Premium Motion Controller (Vanilla ES6+)
 * Fixed Mega-Menu hover/click handling, Spotlight Card Glow, Hero Bar Animations,
 * Command Search, Counters, Currency Switcher, Top-Center Toasts & REST Forms.
 */
(() => {
  'use strict';

  const cfg = window.H101_CONFIG || {};
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Clean Top-Center Toast Helper (never occludes footer controls)
  window.h101Toast = (message) => {
    const stack = document.getElementById('h101-toast-stack');
    if (!stack) return;
    // Keep at most 2 active toasts so screen stays uncluttered
    while (stack.children.length >= 2) {
      stack.firstElementChild.remove();
    }
    const el = document.createElement('div');
    el.className = 'h101-toast';
    el.textContent = message;
    stack.appendChild(el);
    window.setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      el.style.transition = 'opacity 220ms ease, transform 220ms ease';
      window.setTimeout(() => el.remove(), 240);
    }, 2800);
  };

  // 2. Sticky Glass Header & Gold Hairline Scroll Progress
  const header = document.getElementById('h101-header');
  const progressBar = document.getElementById('h101-scroll-progress');
  const onScroll = () => {
    const y = window.scrollY || 0;
    if (header) header.classList.toggle('is-scrolled', y > 10);
    if (progressBar) {
      const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      progressBar.style.transform = `scaleX(${Math.min(1, Math.max(0, y / max)).toFixed(4)})`;
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // 3. Interactive Mega-Menus (Fixed Hover + Click Race Condition!)
  const megaItems = Array.from(document.querySelectorAll('[data-megamenu]'));
  const closeAllMenus = (except = null) => {
    megaItems.forEach((item) => {
      if (item === except) return;
      item.classList.remove('is-open');
      const btn = item.querySelector('.h101-nav__trigger');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    });
  };

  megaItems.forEach((item) => {
    const btn = item.querySelector('.h101-nav__trigger');
    if (!btn) return;
    let closeTimer = null;
    let hoverOpenedAt = 0;

    const openMenu = (viaHover = false) => {
      if (closeTimer) clearTimeout(closeTimer);
      closeAllMenus(item);
      if (!item.classList.contains('is-open')) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        if (viaHover) hoverOpenedAt = performance.now();
      }
    };

    const scheduleClose = () => {
      if (closeTimer) clearTimeout(closeTimer);
      closeTimer = setTimeout(() => {
        item.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
      }, 170);
    };

    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const isOpen = item.classList.contains('is-open');
      // If hover JUST opened this menu (< 350ms ago), keep it open on click instead of snapping shut
      if (isOpen && (performance.now() - hoverOpenedAt) < 350) {
        hoverOpenedAt = 0;
        return;
      }
      if (isOpen) {
        item.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
      } else {
        openMenu(false);
      }
    });

    item.addEventListener('mouseenter', () => openMenu(true));
    item.addEventListener('mouseleave', scheduleClose);
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-megamenu]')) closeAllMenus();
  });

  // Mobile Drawer
  const mobileToggle = document.getElementById('h101-mobile-toggle');
  const mobileDrawer = document.getElementById('h101-mobile-drawer');
  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener('click', () => {
      const open = mobileDrawer.classList.toggle('is-open');
      mobileToggle.setAttribute('aria-expanded', String(open));
    });
  }

  // 4. Cursor-Tracking Soft Champagne Spotlight on Luxury Cards
  if (!reducedMotion && window.matchMedia('(pointer: fine)').matches) {
    document.querySelectorAll('[data-spotlight]').forEach((card) => {
      card.addEventListener('pointermove', (e) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${(e.clientX - rect.left).toFixed(1)}px`);
        card.style.setProperty('--my', `${(e.clientY - rect.top).toFixed(1)}px`);
      }, { passive: true });
    });
  }

  // 5. Command Search Modal (⌘K / Ctrl+K / '/')
  const cmdModal = document.getElementById('h101-cmd-modal');
  const cmdOpenBtn = document.getElementById('h101-cmd-open');
  const cmdCloseBtn = document.getElementById('h101-cmd-close');
  const cmdInput = document.getElementById('h101-cmd-input');
  const cmdResults = document.getElementById('h101-cmd-results');
  const defaultCmdHtml = cmdResults ? cmdResults.innerHTML : '';

  const openCmd = () => {
    if (!cmdModal) return;
    closeAllMenus();
    cmdModal.hidden = false;
    requestAnimationFrame(() => cmdModal.classList.add('is-open'));
    if (cmdInput) {
      cmdInput.value = '';
      setTimeout(() => cmdInput.focus(), 40);
    }
  };

  const closeCmd = () => {
    if (!cmdModal) return;
    cmdModal.classList.remove('is-open');
    setTimeout(() => { cmdModal.hidden = true; }, 220);
  };

  if (cmdOpenBtn) cmdOpenBtn.addEventListener('click', openCmd);
  if (cmdCloseBtn) cmdCloseBtn.addEventListener('click', closeCmd);
  if (cmdModal) {
    cmdModal.addEventListener('click', (e) => {
      if (e.target === cmdModal) closeCmd();
    });
  }

  document.addEventListener('keydown', (e) => {
    const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
    const typing = tag === 'input' || tag === 'textarea' || tag === 'select';
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      openCmd();
    } else if (!typing && e.key === '/') {
      e.preventDefault();
      openCmd();
    } else if (e.key === 'Escape') {
      closeAllMenus();
      if (cmdModal && cmdModal.classList.contains('is-open')) closeCmd();
    }
  });

  if (cmdInput && cmdResults) {
    let debounce = null;
    cmdInput.addEventListener('input', () => {
      const q = cmdInput.value.trim();
      clearTimeout(debounce);
      if (!q) {
        cmdResults.innerHTML = defaultCmdHtml;
        return;
      }
      debounce = setTimeout(async () => {
        try {
          const res = await fetch(`${cfg.restUrl || '/wp-json/hosting101/v1/'}search?q=${encodeURIComponent(q)}`);
          if (!res.ok) return;
          const data = await res.json();
          const items = Array.isArray(data.results) ? data.results : [];
          if (!items.length) {
            cmdResults.innerHTML = `<div style="padding:18px;text-align:center;color:var(--h101-ink-muted);font-size:0.9rem;">No results for "${q.replace(/[<>]/g, '')}".</div>`;
            return;
          }
          cmdResults.innerHTML = items.map((it) => `
            <a class="h101-cmd__item" href="${it.url}">
              <span><strong>${it.title}</strong><br><small style="color:var(--h101-ink-muted);">${it.meta}</small></span>
              <span class="h101-pill" style="font-size:0.7rem;">${it.type}</span>
            </a>
          `).join('');
        } catch {
          // Non-blocking fallback
        }
      }, 200);
    });
  }

  // 6. Scroll Reveal Observer
  const reveals = Array.from(document.querySelectorAll('[data-reveal]'));
  if (reveals.length) {
    if (reducedMotion || !('IntersectionObserver' in window)) {
      reveals.forEach((el) => el.classList.add('is-visible'));
    } else {
      const revealIO = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
      reveals.forEach((el) => revealIO.observe(el));
    }
  }

  // 7. Animated Hero Metric Bars, Numeric Counters & SVG Ring
  const animateCounter = (el) => {
    const target = parseFloat(el.dataset.counter || '0');
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const suffix = el.dataset.suffix || '';
    if (reducedMotion) {
      el.textContent = target.toFixed(decimals) + suffix;
      return;
    }
    const duration = 1050;
    const start = performance.now();
    const tick = (now) => {
      const p = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - p, 4);
      el.textContent = (target * eased).toFixed(decimals) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  const heroBars = Array.from(document.querySelectorAll('[data-bar-width]'));
  const counters = Array.from(document.querySelectorAll('[data-counter]'));
  const rings = Array.from(document.querySelectorAll('[data-ring-percent]'));

  const triggerMetric = (el) => {
    if (el.hasAttribute('data-counter')) animateCounter(el);
    if (el.hasAttribute('data-ring-percent')) {
      const pct = Math.min(100, Math.max(0, parseFloat(el.dataset.ringPercent || '98')));
      el.style.strokeDashoffset = String(314.16 * (1 - pct / 100));
    }
    if (el.hasAttribute('data-bar-width')) {
      el.style.width = el.dataset.barWidth || '90%';
    }
  };

  if ('IntersectionObserver' in window) {
    const metricIO = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        triggerMetric(entry.target);
        obs.unobserve(entry.target);
      });
    }, { threshold: 0.15 });
    [...counters, ...rings, ...heroBars].forEach((el) => metricIO.observe(el));
  } else {
    [...counters, ...rings, ...heroBars].forEach(triggerMetric);
  }

  // 8. Currency Switcher (USD / EUR / GBP)
  const RATES = { USD: { sym: '$', mul: 1 }, EUR: { sym: '€', mul: 0.92 }, GBP: { sym: '£', mul: 0.79 } };
  window.h101FormatPrice = (usdAmount) => {
    const cur = window.h101Currency || cfg.currency || 'USD';
    const r = RATES[cur] || RATES.USD;
    return `${r.sym}${(parseFloat(usdAmount) * r.mul).toFixed(2)}`;
  };

  const currencySelect = document.getElementById('h101-currency-select');
  const applyCurrency = (cur) => {
    window.h101Currency = cur;
    document.querySelectorAll('[data-price-display][data-usd]').forEach((el) => {
      const hasSuffix = el.textContent.includes('/mo');
      el.textContent = window.h101FormatPrice(el.dataset.usd) + (hasSuffix ? '/mo' : '');
    });
  };
  if (currencySelect) {
    const savedCur = localStorage.getItem('h101_currency');
    if (savedCur && RATES[savedCur]) {
      currencySelect.value = savedCur;
      applyCurrency(savedCur);
    }
    currencySelect.addEventListener('change', () => {
      localStorage.setItem('h101_currency', currencySelect.value);
      applyCurrency(currencySelect.value);
      window.h101Toast(`Currency switched to ${currencySelect.value}`);
    });
  }

  // 9. Copy to Clipboard
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy-text]');
    if (!btn) return;
    try {
      await navigator.clipboard.writeText(btn.getAttribute('data-copy-text') || '');
      window.h101Toast('Copied to clipboard');
    } catch {
      window.h101Toast('Press Ctrl+C to copy');
    }
  });

  // 10. Newsletter & Contact Form Submissions
  const newsletterForm = document.getElementById('h101-newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const input = newsletterForm.querySelector('input[type="email"]');
      const email = input ? input.value.trim() : '';
      if (!email || !email.includes('@')) {
        window.h101Toast('Please enter a valid email address.');
        return;
      }
      try {
        const res = await fetch(`${cfg.restUrl || '/wp-json/hosting101/v1/'}subscribe`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, nonce: cfg.formNonce || '' }),
        });
        const data = await res.json();
        window.h101Toast(data.message || 'Subscribed!');
        if (res.ok && input) input.value = '';
      } catch {
        window.h101Toast('Please try again in a moment.');
      }
    });
  }

  const contactForm = document.getElementById('h101-contact-form');
  if (contactForm) {
    const fb = document.getElementById('h101-contact-feedback');
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(contactForm);
      try {
        const res = await fetch(`${cfg.restUrl || '/wp-json/hosting101/v1/'}contact`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: String(fd.get('name') || ''),
            email: String(fd.get('email') || ''),
            topic: String(fd.get('topic') || ''),
            message: String(fd.get('message') || ''),
            company_website: String(fd.get('company_website') || ''),
            nonce: cfg.formNonce || '',
          }),
        });
        const data = await res.json();
        if (fb) {
          fb.style.display = 'block';
          fb.style.background = res.ok ? 'var(--h101-evergreen-soft)' : 'var(--h101-gold-tint)';
          fb.style.border = `1px solid ${res.ok ? 'var(--h101-evergreen-border)' : 'var(--h101-gold-border)'}`;
          fb.style.color = res.ok ? 'var(--h101-evergreen)' : 'var(--h101-gold-ink)';
          fb.textContent = data.message || 'Submitted.';
        }
        if (res.ok) {
          contactForm.reset();
          window.h101Toast('Message sent cleanly');
        }
      } catch {
        window.h101Toast('Could not send message right now.');
      }
    });
  }
})();
