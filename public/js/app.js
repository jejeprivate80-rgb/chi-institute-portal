/* CHI portal — interaction layer: reveal, skeletons, morph menus, page transitions */
(function () {
  'use strict';

  // ---------- reveal on scroll ----------
  const revealables = () => document.querySelectorAll('.reveal:not(.in)');
  let io = null;
  if ('IntersectionObserver' in window) {
    io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add('in');
          io.unobserve(e.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });
    revealables().forEach((el) => io.observe(el));
  } else {
    revealables().forEach((el) => el.classList.add('in'));
  }

  // ---------- dropdown morph ----------
  document.querySelectorAll('[data-menu-toggle]').forEach((btn) => {
    const menu = document.getElementById(btn.getAttribute('data-menu-toggle'));
    if (!menu) return;
    const close = () => { menu.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); };
    btn.addEventListener('click', (ev) => {
      ev.stopPropagation();
      const open = menu.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', (ev) => {
      if (!menu.contains(ev.target)) close();
    });
    document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') close(); });
  });

  // ---------- skeleton layer on internal navigation ----------
  const layer = document.getElementById('skeleton-layer');
  const isInternal = (a) => {
    const href = a.getAttribute('href') || '';
    return href && !href.startsWith('#') && !href.startsWith('mailto:') && !href.startsWith('tel:')
      && !a.target && !a.hasAttribute('download') && !href.startsWith('javascript')
      && (a.origin === location.origin);
  };
  if (layer) {
    document.addEventListener('click', (ev) => {
      const a = ev.target.closest('a');
      if (!a || ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.button !== 0) return;
      if (!isInternal(a)) return;
      if (a.closest('[data-no-skeleton]')) return;
      layer.classList.add('on');
    });
    window.addEventListener('pageshow', () => layer.classList.remove('on'));
    document.querySelectorAll('form').forEach((f) => {
      f.addEventListener('submit', () => {
        if (f.getAttribute('data-no-skeleton') !== null) return;
        const btn = f.querySelector('[type=submit]');
        if (btn) { btn.setAttribute('disabled', 'disabled'); btn.dataset.label = btn.textContent; btn.textContent = 'جارٍ التنفيذ…'; }
      });
    });
  }

  // ---------- input dissolve state for selects ----------
  const syncSelects = () => document.querySelectorAll('.field select').forEach((s) => {
    s.classList.toggle('has-value', !!s.value);
  });
  syncSelects();
  document.addEventListener('change', (ev) => {
    if (ev.target.matches('.field select')) ev.target.classList.toggle('has-value', !!ev.target.value);
  });

  // ---------- error shake on invalid form ----------
  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
      const bad = form.querySelector('input:required:invalid, select:required:invalid');
      if (bad) {
        bad.closest('.field')?.classList.add('shake');
        setTimeout(() => bad.closest('.field')?.classList.remove('shake'), 600);
      }
    });
  });
  const firstError = document.querySelector('.alert.err');
  if (firstError) {
    firstError.scrollIntoView({ block: 'center', behavior: 'smooth' });
  }

  // ---------- file drop hint ----------
  document.querySelectorAll('.file-drop').forEach((drop) => {
    const input = drop.querySelector('input[type=file]');
    if (!input) return;
    drop.addEventListener('click', (ev) => { if (ev.target !== input) input.click(); });
    input.addEventListener('change', () => {
      const name = input.files && input.files[0] ? input.files[0].name : '';
      const label = drop.querySelector('[data-file-name]');
      if (label) label.textContent = name || label.dataset.empty || 'لم يتم اختيار ملف';
      drop.classList.toggle('hot', !!name);
    });
    ['dragenter', 'dragover'].forEach((t) => drop.addEventListener(t, (e) => { e.preventDefault(); drop.classList.add('hot'); }));
    ['dragleave', 'drop'].forEach((t) => drop.addEventListener(t, (e) => { e.preventDefault(); if (t === 'drop' && e.dataTransfer.files[0]) { input.files = e.dataTransfer.files; input.dispatchEvent(new Event('change')); } if (t === 'dragleave') drop.classList.remove('hot'); }));
  });

  // ---------- confirm dialogs ----------
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (ev) => {
      if (!window.confirm(el.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });

  // ---------- save attendance / transcript as PDF ----------
  document.querySelectorAll('[data-print]').forEach((btn) => {
    btn.addEventListener('click', () => window.print());
  });

  // ---------- speed: prefetch internal links on hover (Speculation Rules) ----------
  try {
    if (HTMLScriptElement.supports && HTMLScriptElement.supports('speculationrules')) {
      const rule = {
        prerender: [{ source: 'document', where: { and: [{ href_matches: '/*' }, { not: { href_matches: '/logout' } }] }, eagerness: 'moderate' }]
      };
      const s = document.createElement('script');
      s.type = 'speculationrules';
      s.textContent = JSON.stringify(rule);
      document.head.appendChild(s);
    }
  } catch (e) { /* ignore */ }
})();
