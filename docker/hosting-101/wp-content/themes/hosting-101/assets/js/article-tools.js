/**
 * Hosting 101 — Single Guide / Review Interactive Tools
 * Active Table of Contents IntersectionObserver tracking + Copy buttons on <pre> code blocks.
 */
(() => {
  'use strict';

  const articleBody = document.querySelector('[data-article-body]');
  if (!articleBody) return;

  // 1. Inject Copy Button on every <pre> code block
  articleBody.querySelectorAll('pre').forEach((pre) => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'h101-code-copy';
    btn.textContent = 'Copy';
    btn.addEventListener('click', async () => {
      const code = pre.querySelector('code') ? pre.querySelector('code').textContent : pre.textContent;
      try {
        await navigator.clipboard.writeText((code || '').trim());
        btn.textContent = 'Copied';
        if (typeof window.h101Toast === 'function') window.h101Toast('Code snippet copied');
        setTimeout(() => { btn.textContent = 'Copy'; }, 1800);
      } catch {
        btn.textContent = 'Error';
      }
    });
    pre.appendChild(btn);
  });

  // 2. Sticky Table of Contents Active Heading Highlighting
  const tocLinks = Array.from(document.querySelectorAll('[data-toc-list] a[href^="#"]'));
  if (!tocLinks.length || !('IntersectionObserver' in window)) return;

  const headingMap = new Map();
  tocLinks.forEach((link) => {
    const id = link.getAttribute('href').slice(1);
    const target = document.getElementById(id);
    if (target) headingMap.set(target, link);
  });

  const setActive = (activeLink) => {
    tocLinks.forEach((l) => l.classList.toggle('is-active', l === activeLink));
  };

  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const link = headingMap.get(entry.target);
        if (link) setActive(link);
      }
    });
  }, { rootMargin: '-90px 0px -65% 0px', threshold: 0.05 });

  headingMap.forEach((_, heading) => io.observe(heading));
  if (tocLinks[0]) setActive(tocLinks[0]);
})();
