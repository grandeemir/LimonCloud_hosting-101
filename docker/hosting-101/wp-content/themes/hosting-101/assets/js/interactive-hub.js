/**
 * Hosting 101 — Interactive Product Modules & Smooth Motion
 * Hero 3D tilt, sliding tabs, fluid numeric price morphing, dynamic Benchmark Explorer,
 * 3-step Host Finder, Compare Matrix, Deals Estimator, Guides Filters & FAQ Accordion.
 */
(() => {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fmt = (usd) => (typeof window.h101FormatPrice === 'function')
    ? window.h101FormatPrice(usd)
    : `$${parseFloat(usd).toFixed(2)}`;

  // 1. Silky Desktop Hero 3D Pointer Parallax Tilt
  const tiltStage = document.querySelector('[data-tilt-stage]');
  const tiltCard = document.querySelector('[data-tilt-card]');
  if (tiltStage && tiltCard && !reducedMotion && window.matchMedia('(pointer: fine)').matches) {
    tiltStage.addEventListener('pointermove', (e) => {
      const rect = tiltStage.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      tiltCard.style.transform = `rotateY(${(x * 6).toFixed(2)}deg) rotateX(${(-y * 5).toFixed(2)}deg)`;
    }, { passive: true });
    tiltStage.addEventListener('pointerleave', () => {
      tiltCard.style.transform = 'rotateY(0deg) rotateX(0deg)';
    });
  }

  // Smooth Number Tween for Price Morphing
  const tweenPrice = (el, fromUsd, toUsd) => {
    if (reducedMotion || fromUsd === toUsd) {
      el.textContent = fmt(toUsd);
      return;
    }
    const start = performance.now();
    const dur = 340;
    const step = (now) => {
      const p = Math.min(1, (now - start) / dur);
      const eased = 1 - Math.pow(1 - p, 3);
      const cur = fromUsd + (toUsd - fromUsd) * eased;
      el.textContent = fmt(cur);
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  // 2. Category Tabs with Spring Indicator + Fluid Billing Price Morph
  const tabList = document.querySelector('[data-category-tabs]');
  const plansGrid = document.getElementById('h101-plans-grid');
  const billingSwitch = document.getElementById('h101-billing-switch');

  if (tabList && plansGrid) {
    const indicator = tabList.querySelector('.h101-tabs__indicator');
    const tabs = Array.from(tabList.querySelectorAll('[data-cat-filter]'));
    const cards = Array.from(plansGrid.querySelectorAll('[data-provider-card]'));

    const moveIndicator = (activeTab) => {
      if (!indicator || !activeTab) return;
      indicator.style.width = `${activeTab.offsetWidth}px`;
      indicator.style.transform = `translateX(${activeTab.offsetLeft - 5}px)`;
    };

    const activeInitial = tabs.find((t) => t.classList.contains('is-active')) || tabs[0];
    requestAnimationFrame(() => moveIndicator(activeInitial));
    window.addEventListener('resize', () => {
      const cur = tabs.find((t) => t.classList.contains('is-active'));
      moveIndicator(cur);
    });

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const cat = tab.dataset.catFilter || 'all';
        tabs.forEach((t) => {
          t.classList.toggle('is-active', t === tab);
          t.setAttribute('aria-selected', String(t === tab));
        });
        moveIndicator(tab);
        cards.forEach((card) => {
          const cats = (card.dataset.categories || '').split(/\s+/);
          card.style.display = (cat === 'all' || cats.includes(cat)) ? '' : 'none';
        });
      });
    });

    if (billingSwitch) {
      let annual = true;
      billingSwitch.addEventListener('click', () => {
        annual = !annual;
        billingSwitch.setAttribute('aria-checked', String(annual));
        cards.forEach((card) => {
          const priceEl = card.querySelector('[data-price-display]');
          const noteEl = card.querySelector('[data-billing-note]');
          const prevUsd = parseFloat((priceEl && priceEl.dataset.usd) || card.dataset.priceAnnual || '0');
          const nextUsd = parseFloat(annual ? card.dataset.priceAnnual : card.dataset.priceMonthly);
          const renewalUsd = card.dataset.priceRenewal;
          if (priceEl && !Number.isNaN(nextUsd)) {
            priceEl.dataset.usd = nextUsd.toFixed(2);
            priceEl.classList.remove('is-morphing');
            void priceEl.offsetWidth;
            priceEl.classList.add('is-morphing');
            tweenPrice(priceEl, prevUsd, nextUsd);
          }
          if (noteEl) {
            noteEl.innerHTML = annual
              ? `Annual billing · Renews at <span data-price-display data-usd="${Number(renewalUsd).toFixed(2)}">${fmt(renewalUsd)}/mo</span>`
              : `Flexible monthly billing · Cancel anytime`;
          }
        });
      });
    }
  }

  // 3. Interactive Speed & Benchmark Explorer (Fixed Dynamic Direction Badge + Animated Bars + SVG Data Points)
  document.querySelectorAll('[data-benchmark-explorer]').forEach((shell) => {
    let data = [];
    try { data = JSON.parse(shell.dataset.benchmarks || '[]'); } catch { data = []; }
    if (!data.length) return;

    const barsWrap = shell.querySelector('[data-bm-bars]');
    const curveTitle = shell.querySelector('[data-bm-curve-title]');
    const directionBadge = shell.querySelector('[data-bm-direction]');
    const leaderEl = shell.querySelector('[data-bm-leader]');
    const pathEl = shell.querySelector('[data-bm-path]');
    const areaEl = shell.querySelector('[data-bm-area]');
    const dotsGroup = shell.querySelector('[data-bm-dots]');

    let region = 'us';
    let metric = 'ttfb';

    const REGION_LABELS = { us: 'North America', eu: 'Europe', ap: 'Asia Pacific' };
    const METRIC_LABELS = { ttfb: 'Response Time', lcp: 'Page Load', users: 'Traffic Capacity', uptime: 'Uptime' };

    const getVal = (row) => {
      if (metric === 'ttfb') return Number(row[`${region}_ttfb`] || row.us_ttfb || 110);
      if (metric === 'lcp') return Number(row[`${region}_lcp`] || row.us_lcp || 0.75);
      if (metric === 'users') return Number(row.users || 1400);
      return Number(row.uptime || 99.98);
    };

    const render = () => {
      const lowerBetter = (metric === 'ttfb' || metric === 'lcp');
      const sorted = [...data].sort((a, b) => lowerBetter ? (getVal(a) - getVal(b)) : (getVal(b) - getVal(a)));
      const vals = sorted.map(getVal);
      const maxVal = Math.max(...vals, 1);

      if (directionBadge) {
        directionBadge.textContent = lowerBetter ? 'Lower is faster' : 'Higher is better';
      }
      if (leaderEl && sorted[0]) {
        leaderEl.textContent = sorted[0].provider;
      }

      if (barsWrap) {
        barsWrap.innerHTML = sorted.map((row) => {
          const v = getVal(row);
          let pct = 50;
          if (metric === 'ttfb') pct = Math.max(24, Math.min(100, (1 - (v - 62) / 128) * 100));
          else if (metric === 'lcp') pct = Math.max(26, Math.min(100, (1 - (v - 0.45) / 0.78) * 100));
          else if (metric === 'uptime') pct = Math.max(46, ((v - 99.92) / 0.08) * 100);
          else pct = Math.max(24, (v / maxVal) * 100);

          const label = metric === 'ttfb' ? `${v} ms`
            : metric === 'lcp' ? `${v.toFixed(2)} s`
            : metric === 'uptime' ? `${v.toFixed(2)}%`
            : `${v.toLocaleString()} users`;

          return `
            <div class="h101-bm-row">
              <div class="h101-bm-row__meta">
                <span>${row.provider}</span>
                <span class="h101-mono">${label}</span>
              </div>
              <div class="h101-bm-track">
                <div class="h101-bm-fill" data-target-w="${pct.toFixed(1)}%" style="width:0%"></div>
              </div>
            </div>
          `;
        }).join('');

        // Trigger smooth animated bar fill on next paint
        requestAnimationFrame(() => {
          barsWrap.querySelectorAll('.h101-bm-fill').forEach((bar) => {
            bar.style.width = bar.getAttribute('data-target-w') || '50%';
          });
        });
      }

      if (curveTitle) {
        curveTitle.textContent = `${METRIC_LABELS[metric] || 'Performance'} · ${REGION_LABELS[region] || 'Global'}`;
      }

      if (pathEl && areaEl && sorted.length >= 2) {
        const stepX = 325 / (sorted.length - 1);
        const pts = sorted.map((row, idx) => {
          const v = getVal(row);
          const norm = lowerBetter ? (1 - Math.min(1, (v - 55) / (maxVal * 0.95))) : (v / (maxVal * 1.04));
          const x = 20 + idx * stepX;
          const y = 142 - Math.max(0.08, Math.min(0.95, norm)) * 104;
          return [x, Math.max(26, Math.min(142, y))];
        });

        let d = `M ${pts[0][0].toFixed(1)} ${pts[0][1].toFixed(1)}`;
        for (let i = 1; i < pts.length; i++) {
          const xc = ((pts[i - 1][0] + pts[i][0]) / 2).toFixed(1);
          const yc = ((pts[i - 1][1] + pts[i][1]) / 2).toFixed(1);
          d += ` Q ${pts[i - 1][0].toFixed(1)} ${pts[i - 1][1].toFixed(1)}, ${xc} ${yc}`;
        }
        const last = pts[pts.length - 1];
        d += ` T ${last[0].toFixed(1)} ${last[1].toFixed(1)}`;
        pathEl.setAttribute('d', d);
        areaEl.setAttribute('d', `${d} L 345 155 L 20 155 Z`);

        if (dotsGroup) {
          dotsGroup.innerHTML = pts.map(([x, y], idx) => (
            `<circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${idx === 0 ? 4.5 : 3.2}" fill="#FFFFFF" stroke="${idx === 0 ? '#B08A30' : '#0F172A'}" stroke-width="2"/>`
          )).join('');
        }
      }
    };

    shell.querySelectorAll('[data-bm-regions] button').forEach((btn) => {
      btn.addEventListener('click', () => {
        shell.querySelectorAll('[data-bm-regions] button').forEach((b) => b.classList.toggle('is-active', b === btn));
        region = btn.dataset.region || 'us';
        render();
      });
    });

    shell.querySelectorAll('[data-bm-metrics] button').forEach((btn) => {
      btn.addEventListener('click', () => {
        shell.querySelectorAll('[data-bm-metrics] button').forEach((b) => b.classList.toggle('is-active', b === btn));
        metric = btn.dataset.metric || 'ttfb';
        render();
      });
    });

    render();
  });

  // 4. 3-Step Interactive Host Finder
  const finder = document.querySelector('[data-stack-finder]');
  if (finder) {
    let step = 1;
    let project = 'blog';
    let traffic = 'starter';

    const navBtns = Array.from(finder.querySelectorAll('[data-step-nav]'));
    const panels = Array.from(finder.querySelectorAll('[data-step-panel]'));
    const prevBtn = finder.querySelector('[data-step-prev]');
    const nextBtn = finder.querySelector('[data-step-next]');

    const computeMatch = () => {
      let rec = { title: 'Hostinger Business NVMe', desc: 'Fast global speed, generous NVMe storage, and effortless management at the best annual value.', price: '$2.99/mo', ttfb: '112 ms', tier: 'Shared NVMe' };
      if (project === 'saas' || traffic === 'enterprise') {
        rec = { title: 'Hetzner Cloud Dedicated VPS', desc: 'Dedicated high-speed servers with huge NVMe capacity and flat monthly pricing for heavy traffic.', price: '$14.90/mo', ttfb: '88 ms', tier: 'Cloud VPS' };
      } else if (project === 'woocommerce' || traffic === 'scale') {
        rec = { title: 'Kinsta Managed WordPress', desc: 'Isolated cloud containers and global edge caching built for fast, reliable online stores.', price: '$29.17/mo', ttfb: '96 ms', tier: 'Managed' };
      } else if (project === 'agency' || traffic === 'growth') {
        rec = { title: 'Cloudways Flexible Cloud', desc: 'Managed multi-cloud hosting with instant scaling and zero renewal hikes.', price: '$24.50/mo', ttfb: '121 ms', tier: 'Managed Cloud' };
      }
      const set = (sel, txt) => { const el = finder.querySelector(sel); if (el) el.textContent = txt; };
      set('[data-match-title]', rec.title);
      set('[data-match-desc]', rec.desc);
      set('[data-match-price]', rec.price);
      set('[data-match-ttfb]', rec.ttfb);
      set('[data-match-tier]', rec.tier);
    };

    const syncStep = () => {
      navBtns.forEach((b) => b.classList.toggle('is-active', Number(b.dataset.stepNav) === step));
      panels.forEach((p) => {
        const show = Number(p.dataset.stepPanel) === step;
        p.hidden = !show;
        if (show) {
          p.classList.remove('h101-step-enter');
          void p.offsetWidth;
          p.classList.add('h101-step-enter');
        }
      });
      if (prevBtn) prevBtn.style.visibility = step === 1 ? 'hidden' : 'visible';
      if (nextBtn) nextBtn.textContent = step === 3 ? 'Compare All Hosts →' : 'Continue →';
      if (step === 3) computeMatch();
    };

    navBtns.forEach((b) => b.addEventListener('click', () => { step = Number(b.dataset.stepNav); syncStep(); }));
    finder.querySelectorAll('[data-pick-project]').forEach((b) => {
      b.addEventListener('click', () => {
        finder.querySelectorAll('[data-pick-project]').forEach((x) => x.classList.toggle('is-selected', x === b));
        project = b.dataset.pickProject;
      });
    });
    finder.querySelectorAll('[data-pick-traffic]').forEach((b) => {
      b.addEventListener('click', () => {
        finder.querySelectorAll('[data-pick-traffic]').forEach((x) => x.classList.toggle('is-selected', x === b));
        traffic = b.dataset.pickTraffic;
      });
    });
    if (prevBtn) prevBtn.addEventListener('click', () => { step = Math.max(1, step - 1); syncStep(); });
    if (nextBtn) nextBtn.addEventListener('click', () => {
      if (step < 3) { step++; syncStep(); }
      else window.location.href = (window.H101_CONFIG && window.H101_CONFIG.compareUrl) || '/compare/';
    });
    syncStep();
  }

  // 5. Comparison Matrix Filtering, Sorting & Expandable Drawers
  const matrixWrap = document.querySelector('[data-compare-matrix]');
  if (matrixWrap) {
    const tbody = document.getElementById('h101-matrix-body');
    const catSel = document.getElementById('h101-matrix-cat');
    const cdnChk = document.getElementById('h101-filter-cdn');
    const bkpChk = document.getElementById('h101-filter-backups');
    const sortSel = document.getElementById('h101-matrix-sort');

    const applyMatrix = () => {
      if (!tbody) return;
      const rows = Array.from(tbody.querySelectorAll('[data-matrix-row]'));
      const cat = catSel ? catSel.value : 'all';
      const needCdn = cdnChk ? cdnChk.checked : false;
      const needBkp = bkpChk ? bkpChk.checked : false;
      const sortMode = sortSel ? sortSel.value : 'rating-desc';

      rows.sort((a, b) => {
        const val = (el, k) => parseFloat(el.dataset[k] || '0');
        if (sortMode === 'ttfb-asc') return val(a, 'ttfb') - val(b, 'ttfb');
        if (sortMode === 'price-asc') return val(a, 'price') - val(b, 'price');
        if (sortMode === 'users-desc') return val(b, 'users') - val(a, 'users');
        return val(b, 'rating') - val(a, 'rating');
      });

      rows.forEach((row) => {
        const drawer = document.getElementById(row.dataset.drawer || '');
        const cats = (row.dataset.categories || '').split(/\s+/);
        const visible = (cat === 'all' || cats.includes(cat))
          && (!needCdn || row.dataset.cdn === '1')
          && (!needBkp || row.dataset.backups === '1');
        row.style.display = visible ? '' : 'none';
        tbody.appendChild(row);
        if (drawer) {
          if (!visible) drawer.hidden = true;
          tbody.appendChild(drawer);
        }
      });
    };

    [catSel, cdnChk, bkpChk, sortSel].forEach((el) => el && el.addEventListener('change', applyMatrix));

    const hashCat = window.location.hash.replace('#', '');
    if (catSel && ['shared', 'managed-wordpress', 'cloud', 'vps'].includes(hashCat)) {
      catSel.value = hashCat;
      applyMatrix();
    }

    matrixWrap.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-toggle-drawer]');
      if (!btn) return;
      const drawer = document.getElementById(btn.getAttribute('data-toggle-drawer'));
      if (!drawer) return;
      const open = drawer.hidden;
      drawer.hidden = !open;
      btn.setAttribute('aria-expanded', String(open));
    });
  }

  // 6. Deals Budget Estimator Slider
  const slider = document.getElementById('h101-traffic-slider');
  if (slider) {
    const TIERS = {
      1: { label: '10,000 / mo', tier: 'Recommended: Starter NVMe', provider: 'Hostinger Business NVMe', reason: 'Effortless setup, free SSL, and crisp global response speeds under $3/mo.', monthly: '$2.99/mo', savings: '$132/yr', stack: 'NVMe Edge' },
      2: { label: '35,000 / mo', tier: 'Recommended: Business NVMe', provider: 'Hostinger Business NVMe', reason: '200 GB NVMe storage handles up to 50k monthly visits comfortably.', monthly: '$2.99/mo', savings: '$132/yr', stack: 'NVMe Edge' },
      3: { label: '120,000 / mo', tier: 'Recommended: Managed Cloud', provider: 'Cloudways Flexible 2GB', reason: 'Dedicated cloud resources with instant vertical scaling and flat renewals.', monthly: '$24.50/mo', savings: '$42/yr', stack: 'Multi-Cloud' },
      4: { label: '400,000 / mo', tier: 'Recommended: Managed Edge', provider: 'Kinsta Managed WordPress', reason: 'Isolated cloud containers with global edge caching across 260+ cities.', monthly: '$29.17/mo', savings: '$70/yr', stack: 'Global Edge' },
      5: { label: '1,000,000+ / mo', tier: 'Recommended: Dedicated Cloud', provider: 'Hetzner Cloud Dedicated VPS', reason: 'Dedicated NVMe compute built for sustained high-concurrency traffic.', monthly: '$14.90/mo', savings: '$420/yr', stack: 'Cloud VPS' },
    };

    const syncSlider = () => {
      const t = TIERS[slider.value] || TIERS[2];
      const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
      set('h101-traffic-readout', t.label);
      set('h101-est-tier', t.tier);
      set('h101-est-provider', t.provider);
      set('h101-est-reason', t.reason);
      set('h101-est-monthly', t.monthly);
      set('h101-est-savings', t.savings);
      set('h101-est-stack', t.stack);
    };
    slider.addEventListener('input', syncSlider);
    syncSlider();
  }

  // 7. Guides Hub Filters
  const hub = document.querySelector('[data-guides-hub]');
  if (hub) {
    let activeTopic = 'all';
    let activeLevel = 'all';
    const cards = Array.from(hub.querySelectorAll('[data-guide-card]'));

    const filterHub = () => {
      cards.forEach((card) => {
        const matchTopic = activeTopic === 'all' || card.dataset.topic === activeTopic;
        const matchLevel = activeLevel === 'all' || card.dataset.level === activeLevel;
        card.style.display = (matchTopic && matchLevel) ? '' : 'none';
      });
    };

    hub.querySelectorAll('[data-guide-topic-filter] button').forEach((btn) => {
      btn.addEventListener('click', () => {
        hub.querySelectorAll('[data-guide-topic-filter] button').forEach((b) => b.classList.toggle('is-active', b === btn));
        activeTopic = btn.dataset.topic || 'all';
        filterHub();
      });
    });

    hub.querySelectorAll('[data-guide-level-filter] button').forEach((btn) => {
      btn.addEventListener('click', () => {
        hub.querySelectorAll('[data-guide-level-filter] button').forEach((b) => b.classList.toggle('is-active', b === btn));
        activeLevel = btn.dataset.level || 'all';
        filterHub();
      });
    });
  }

  // 8. FAQ Accordion
  const faqRoot = document.querySelector('[data-faq-accordion]');
  if (faqRoot) {
    faqRoot.querySelectorAll('[data-faq-item]').forEach((item) => {
      const btn = item.querySelector('.h101-faq-trigger');
      if (!btn) return;
      btn.addEventListener('click', () => {
        const open = item.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(open));
      });
    });
  }
})();
