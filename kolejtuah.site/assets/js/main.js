/* MTKT Portal — Vanilla JavaScript. Tiada analytics, cookies tracking atau pengumpulan borang. */
(() => {
  'use strict';
  const header = document.querySelector('#site-header');
  const toggle = document.querySelector('#menu-toggle');
  const menu = document.querySelector('#mobile-nav');
  const iconPath = (name) => {
    const use = toggle?.querySelector('use');
    if (!use) return;
    const href = use.getAttribute('href') || '';
    use.setAttribute('href', href.replace(/#[a-z-]+$/, '#' + name));
  };
  const setMenuOpen = (open) => {
    if (!toggle || !menu) return;
    menu.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    menu.inert = !open;
    iconPath(open ? 'x' : 'menu');
    document.body.classList.toggle('menu-open', open);
    if (open) menu.querySelector('a')?.focus();
    else toggle.focus();
  };
  toggle?.addEventListener('click', () => setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true'));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && toggle?.getAttribute('aria-expanded') === 'true') setMenuOpen(false);
  });
  document.addEventListener('click', (event) => {
    if (toggle?.getAttribute('aria-expanded') === 'true' && !header?.contains(event.target)) setMenuOpen(false);
  });
  window.addEventListener('resize', () => {
    if (window.innerWidth > 1000 && toggle?.getAttribute('aria-expanded') === 'true') setMenuOpen(false);
  });
  const onScroll = () => header?.classList.toggle('scrolled', window.scrollY > 16);
  window.addEventListener('scroll', onScroll, {passive: true}); onScroll();
  // Reveal ringan; kandungan kekal kelihatan jika IntersectionObserver tidak tersedia.
  const items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const obs = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {if (entry.isIntersecting) {entry.target.classList.add('visible');observer.unobserve(entry.target);}});
    }, {threshold: 0.08, rootMargin: '0px 0px 30px 0px'});
    items.forEach(item => {item.classList.add('reveal-ready');obs.observe(item);});
  }
  const dialog = document.querySelector('#gallery-dialog');
  if (dialog && typeof dialog.showModal === 'function') {
    document.querySelectorAll('[data-gallery-src]').forEach(btn => {
      btn.addEventListener('click', () => {
        const image = dialog.querySelector('#dialog-image');
        const caption = dialog.querySelector('#dialog-caption');
        image.src = btn.dataset.gallerySrc;
        image.alt = btn.dataset.galleryTitle;
        caption.textContent = btn.dataset.galleryTitle;
        dialog.showModal();
      });
    });
    dialog.querySelector('#dialog-close')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {if (event.target === dialog) dialog.close();});
  }
})();
