'use strict';
(() => {
  const key = 'brocode-website-theme';
  const system = window.matchMedia('(prefers-color-scheme: dark)');
  let preference = null;
  try { const saved = localStorage.getItem(key); if (saved === 'dark' || saved === 'light') preference = saved; } catch (_) { /* Storage can be disabled in private browsers. */ }
  const apply = theme => {
    const dark = theme === 'dark';
    document.documentElement.dataset.theme = theme;
    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.content = dark ? '#141c2c' : '#f4f6fb';
    const button = document.querySelector('.theme-toggle');
    if (button) {
      button.hidden = false;
      button.setAttribute('aria-pressed', String(dark));
      button.setAttribute('aria-label', dark ? 'Switch to day mode' : 'Switch to night mode');
      button.title = dark ? 'Switch to day mode' : 'Switch to night mode';
      button.querySelector('.theme-label').textContent = dark ? 'Day' : 'Night';
    }
  };
  const refresh = () => apply(preference || (system.matches ? 'dark' : 'light'));
  refresh();
  document.addEventListener('DOMContentLoaded', () => {
    refresh();
    document.querySelector('.theme-toggle').addEventListener('click', () => {
      preference = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem(key, preference); } catch (_) { /* Keep the toggle usable without storage. */ }
      refresh();
    });
  });
  system.addEventListener('change', () => { if (!preference) refresh(); });
  window.addEventListener('storage', event => {
    if (event.key !== key && event.key !== null) return;
    preference = event.newValue === 'dark' || event.newValue === 'light' ? event.newValue : null;
    refresh();
  });
})();
