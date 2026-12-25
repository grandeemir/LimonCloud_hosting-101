/**
 * Hosting 101 — Real Crystalline 6-Point Snowflake Engine (New Year 2027 Edition)
 * Zero plain round dots/orbs — 100% genuine high-resolution dendritic, stellar-plate,
 * fern-crystal, and champagne-gold 6-fold symmetrical snowflakes rendered via 96x96 sprite caches.
 */
(() => {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Dismissible Holiday Bar + Live New Year 2027 Countdown
  const bar = document.getElementById('h101-holiday-bar');
  const closeBtn = document.getElementById('h101-holiday-close');
  const countdownEl = document.getElementById('h101-countdown');

  if (bar && sessionStorage.getItem('h101_bar_dismissed') === '1') {
    bar.hidden = true;
  }

  if (bar && closeBtn) {
    closeBtn.addEventListener('click', () => {
      bar.hidden = true;
      sessionStorage.setItem('h101_bar_dismissed', '1');
    });
  }

  if (countdownEl) {
    const targetTime = Date.parse(countdownEl.getAttribute('data-target') || '2027-01-01T23:59:59Z') || Date.parse('2027-01-01T23:59:59Z');
    const pad = (n) => String(Math.max(0, Math.floor(n))).padStart(2, '0');
    const renderTimer = () => {
      const diff = targetTime - Date.now();
      if (diff <= 0) {
        countdownEl.textContent = 'Happy New Year 2027';
        return;
      }
      const d = Math.floor(diff / 86400000);
      const h = Math.floor((diff % 86400000) / 3600000);
      const m = Math.floor((diff % 3600000) / 60000);
      const s = Math.floor((diff % 60000) / 1000);
      countdownEl.textContent = `${d}d ${pad(h)}h ${pad(m)}m ${pad(s)}s left`;
    };
    renderTimer();
    window.setInterval(renderTimer, 1000);
  }

  // 2. Real Crystalline Snowflake Canvas Engine
  const canvas = document.getElementById('h101-holiday-canvas');
  const toggleBtn = document.getElementById('h101-snow-toggle');
  if (!canvas || reducedMotion) {
    if (toggleBtn) toggleBtn.style.display = 'none';
    return;
  }

  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  let enabled = localStorage.getItem('h101_snow') !== 'off';
  let rafId = null;
  let width = 0;
  let height = 0;
  let pointerX = -9999;
  let pointerY = -9999;
  let targetWind = 0;
  let currentWind = 0;
  let lastScrollY = window.scrollY || 0;
  let scrollVelocity = 0;

  const makeSprite = (size, drawFn) => {
    const c = document.createElement('canvas');
    c.width = size;
    c.height = size;
    const g = c.getContext('2d');
    if (g) {
      g.translate(size / 2, size / 2);
      drawFn(g, size / 2);
    }
    return c;
  };

  // Helper: Draw a crisp hexagon
  const drawHex = (g, r) => {
    g.beginPath();
    for (let i = 0; i < 6; i++) {
      const a = (i * Math.PI) / 3 - Math.PI / 6;
      const x = Math.cos(a) * r;
      const y = Math.sin(a) * r;
      if (i === 0) g.moveTo(x, y);
      else g.lineTo(x, y);
    }
    g.closePath();
  };

  // Crystal 1: Classic Intricate Dendritic Snowflake (Cool Glacial Ice Blue-Silver)
  const spriteDendrite = makeSprite(96, (g, r) => {
    const arm = r * 0.84;
    g.strokeStyle = 'rgba(104, 142, 182, 0.92)';
    g.lineCap = 'round';
    g.lineJoin = 'round';

    // Subtle hexagonal crystal center prism
    drawHex(g, arm * 0.24);
    g.fillStyle = 'rgba(226, 240, 252, 0.72)';
    g.fill();
    g.lineWidth = 1.6;
    g.stroke();

    for (let i = 0; i < 6; i++) {
      g.save();
      g.rotate((i * Math.PI) / 3);

      // Main spine
      g.lineWidth = 2.3;
      g.beginPath();
      g.moveTo(0, 0);
      g.lineTo(0, -arm);
      g.stroke();

      // 3 tiers of dendritic side needles
      const tiers = [
        { y: -arm * 0.36, len: arm * 0.24, w: 1.8 },
        { y: -arm * 0.62, len: arm * 0.30, w: 1.7 },
        { y: -arm * 0.83, len: arm * 0.17, w: 1.5 },
      ];
      tiers.forEach((tier) => {
        g.lineWidth = tier.w;
        g.beginPath();
        g.moveTo(0, tier.y);
        g.lineTo(-tier.len * 0.78, tier.y - tier.len * 0.62);
        g.moveTo(0, tier.y);
        g.lineTo(tier.len * 0.78, tier.y - tier.len * 0.62);
        g.stroke();
      });

      g.restore();
    }
  });

  // Crystal 2: Faceted Stellar-Plate Snowflake (Architectural Frost Silver-Blue)
  const spriteStellarPlate = makeSprite(96, (g, r) => {
    const arm = r * 0.82;
    g.strokeStyle = 'rgba(92, 128, 168, 0.9)';
    g.lineCap = 'round';
    g.lineJoin = 'round';

    // Double concentric crystal hexagon plates
    drawHex(g, arm * 0.34);
    g.fillStyle = 'rgba(218, 234, 248, 0.55)';
    g.fill();
    g.lineWidth = 1.7;
    g.stroke();

    drawHex(g, arm * 0.17);
    g.lineWidth = 1.3;
    g.stroke();

    for (let i = 0; i < 6; i++) {
      g.save();
      g.rotate((i * Math.PI) / 3);

      // Primary crystal ray
      g.lineWidth = 2.1;
      g.beginPath();
      g.moveTo(0, 0);
      g.lineTo(0, -arm);
      g.stroke();

      // Faceted diamond plate near tip
      g.fillStyle = 'rgba(228, 241, 253, 0.85)';
      g.lineWidth = 1.5;
      g.beginPath();
      g.moveTo(0, -arm);
      g.lineTo(-5.5, -arm * 0.78);
      g.lineTo(0, -arm * 0.62);
      g.lineTo(5.5, -arm * 0.78);
      g.closePath();
      g.fill();
      g.stroke();

      // Mid angled spikes
      g.beginPath();
      g.moveTo(0, -arm * 0.48);
      g.lineTo(-10, -arm * 0.64);
      g.moveTo(0, -arm * 0.48);
      g.lineTo(10, -arm * 0.64);
      g.stroke();

      g.restore();
    }
  });

  // Crystal 3: Delicate Fern-Branch Ice Crystal (Light Crisp Winter Silver)
  const spriteFernCrystal = makeSprite(96, (g, r) => {
    const arm = r * 0.86;
    g.strokeStyle = 'rgba(126, 158, 192, 0.88)';
    g.lineCap = 'round';

    for (let i = 0; i < 6; i++) {
      g.save();
      g.rotate((i * Math.PI) / 3);

      g.lineWidth = 1.9;
      g.beginPath();
      g.moveTo(0, 0);
      g.lineTo(0, -arm);
      g.stroke();

      // Fine fern needles along the full spine
      g.lineWidth = 1.35;
      for (let step = 1; step <= 4; step++) {
        const y = -arm * (0.22 + step * 0.165);
        const span = arm * (step === 2 ? 0.27 : step === 3 ? 0.22 : 0.14);
        g.beginPath();
        g.moveTo(0, y);
        g.lineTo(-span * 0.82, y - span * 0.56);
        g.moveTo(0, y);
        g.lineTo(span * 0.82, y - span * 0.56);
        g.stroke();
      }
      g.restore();
    }
  });

  // Crystal 4: New Year 2027 Champagne-Gold Crystalline Snowflake (Genuine 6-Arm Crystal in Warm Gold)
  const spriteGoldCrystal = makeSprite(96, (g, r) => {
    const arm = r * 0.82;
    g.strokeStyle = 'rgba(196, 152, 56, 0.92)';
    g.lineCap = 'round';
    g.lineJoin = 'round';

    drawHex(g, arm * 0.24);
    g.fillStyle = 'rgba(252, 245, 224, 0.82)';
    g.fill();
    g.lineWidth = 1.6;
    g.stroke();

    for (let i = 0; i < 6; i++) {
      g.save();
      g.rotate((i * Math.PI) / 3);

      g.lineWidth = 2.15;
      g.beginPath();
      g.moveTo(0, 0);
      g.lineTo(0, -arm);
      g.stroke();

      // Golden crystalline V-branches
      g.lineWidth = 1.65;
      g.beginPath();
      g.moveTo(0, -arm * 0.44);
      g.lineTo(-arm * 0.22, -arm * 0.62);
      g.moveTo(0, -arm * 0.44);
      g.lineTo(arm * 0.22, -arm * 0.62);

      g.moveTo(0, -arm * 0.72);
      g.lineTo(-arm * 0.15, -arm * 0.86);
      g.moveTo(0, -arm * 0.72);
      g.lineTo(arm * 0.15, -arm * 0.86);
      g.stroke();

      // Tiny faceted crystal star tip
      g.fillStyle = 'rgba(232, 206, 136, 0.95)';
      g.beginPath();
      g.moveTo(0, -arm - 3);
      g.lineTo(-3, -arm + 2);
      g.lineTo(0, -arm + 5);
      g.lineTo(3, -arm + 2);
      g.closePath();
      g.fill();

      g.restore();
    }
  });

  const particles = [];
  const getTargetCount = () => (window.innerWidth < 768 ? 44 : 78);

  const resize = () => {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  };

  const spawn = (randomY = false) => {
    // 3 Depth Parallax Layers (distant tiny crystals -> mid crystals -> crisp foreground crystals)
    const layerRoll = Math.random();
    const depth = layerRoll < 0.40 ? 0.50 + Math.random() * 0.22
      : layerRoll < 0.80 ? 0.78 + Math.random() * 0.34
      : 1.15 + Math.random() * 0.40;

    // 100% Real Crystalline Snowflakes (32% Dendrite, 26% Stellar Plate, 24% Fern, 18% New Year Champagne Gold Crystal)
    const roll = Math.random();
    let sprite = spriteDendrite;
    let isGold = false;

    if (roll >= 0.32 && roll < 0.58) {
      sprite = spriteStellarPlate;
    } else if (roll >= 0.58 && roll < 0.82) {
      sprite = spriteFernCrystal;
    } else if (roll >= 0.82) {
      sprite = spriteGoldCrystal;
      isGold = true;
    }

    const size = (15 + Math.random() * 14) * depth;
    const baseAlpha = isGold ? (0.48 + Math.random() * 0.36) : (0.42 + Math.random() * 0.38);

    return {
      sprite,
      isGold,
      x: Math.random() * width,
      y: randomY ? Math.random() * height : -(size + Math.random() * 48),
      size,
      depth,
      vy: (0.36 + Math.random() * 0.52) * depth,
      vx: (Math.random() - 0.5) * 0.24,
      swayAmp: (0.32 + Math.random() * 0.58) * depth,
      swayFreq: 0.00065 + Math.random() * 0.00085,
      phase: Math.random() * Math.PI * 2,
      angle: Math.random() * Math.PI * 2,
      spin: (Math.random() < 0.5 ? -1 : 1) * (0.005 + Math.random() * 0.014),
      alpha: Math.min(0.88, baseAlpha * (0.7 + depth * 0.25)),
      twinkleFreq: 0.0018 + Math.random() * 0.0024,
    };
  };

  const init = () => {
    particles.length = 0;
    const count = getTargetCount();
    for (let i = 0; i < count; i++) {
      particles.push(spawn(true));
    }
  };

  window.addEventListener('pointermove', (e) => {
    pointerX = e.clientX;
    pointerY = e.clientY;
    if (width > 0) targetWind = ((e.clientX / width) - 0.5) * 0.72;
  }, { passive: true });

  window.addEventListener('pointerleave', () => {
    pointerX = -9999;
    pointerY = -9999;
    targetWind = 0;
  }, { passive: true });

  window.addEventListener('scroll', () => {
    const sy = window.scrollY || 0;
    const delta = sy - lastScrollY;
    lastScrollY = sy;
    scrollVelocity = Math.max(-10, Math.min(10, scrollVelocity + delta * 0.035));
  }, { passive: true });

  const renderFrame = (t) => {
    if (!enabled) return;
    ctx.clearRect(0, 0, width, height);

    const ambientGust = Math.sin(t * 0.00026) * 0.32 + Math.sin(t * 0.00063) * 0.14;
    currentWind += (targetWind - currentWind) * 0.035;
    scrollVelocity *= 0.9;
    const totalWind = ambientGust + currentWind;

    for (let i = 0; i < particles.length; i++) {
      const p = particles[i];

      let pushX = 0;
      let pushY = 0;
      const dx = p.x - pointerX;
      const dy = p.y - pointerY;
      const distSq = dx * dx + dy * dy;
      if (distSq < 19600 && distSq > 1) {
        const dist = Math.sqrt(distSq);
        const force = (1 - dist / 140) * 0.9 * p.depth;
        pushX = (dx / dist) * force;
        pushY = (dy / dist) * force * 0.45;
      }

      p.y += p.vy + pushY - scrollVelocity * 0.16 * p.depth;
      p.x += p.vx + Math.sin(t * p.swayFreq + p.phase) * p.swayAmp + totalWind * p.depth + pushX;
      p.angle += p.spin;

      if (p.y > height + p.size + 20) {
        particles[i] = spawn(false);
        continue;
      }
      if (p.y < -p.size - 64) p.y = height + p.size;
      if (p.x < -p.size - 16) p.x = width + p.size;
      if (p.x > width + p.size + 16) p.x = -p.size;

      // Delicate crystalline light glint as facets catch light while rotating
      const glint = p.isGold
        ? (0.64 + 0.36 * Math.sin(t * p.twinkleFreq + p.phase))
        : (0.82 + 0.18 * Math.sin(t * p.twinkleFreq + p.phase));

      ctx.globalAlpha = p.alpha * glint;
      const half = p.size / 2;

      ctx.save();
      ctx.translate(p.x, p.y);
      ctx.rotate(p.angle);
      ctx.drawImage(p.sprite, -half, -half, p.size, p.size);
      ctx.restore();
    }

    ctx.globalAlpha = 1;
    rafId = requestAnimationFrame(renderFrame);
  };

  const syncUI = () => {
    canvas.classList.toggle('is-paused', !enabled);
    if (toggleBtn) {
      toggleBtn.setAttribute('aria-pressed', String(enabled));
      const label = toggleBtn.querySelector('span');
      if (label) label.textContent = enabled ? 'Snowfall: On' : 'Snowfall: Off';
    }
  };

  const start = () => {
    if (!enabled || rafId) return;
    rafId = requestAnimationFrame(renderFrame);
  };

  const stop = () => {
    if (rafId) {
      cancelAnimationFrame(rafId);
      rafId = null;
    }
    ctx.clearRect(0, 0, width, height);
  };

  resize();
  init();
  syncUI();
  if (enabled) start();

  let resizeTimer = null;
  window.addEventListener('resize', () => {
    resize();
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      const target = getTargetCount();
      while (particles.length < target) particles.push(spawn(true));
      if (particles.length > target) particles.length = target;
    }, 200);
  }, { passive: true });

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stop();
    else if (enabled) start();
  });

  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      enabled = !enabled;
      localStorage.setItem('h101_snow', enabled ? 'on' : 'off');
      syncUI();
      if (enabled) start();
      else stop();
    });
  }
})();
