(() => {
  'use strict';
  const key = 'vaccination-booking-theme';
  const root = document.documentElement;

  function select(theme) {
    root.dataset.theme = theme === 'dark' ? 'dark' : 'light';
  }

  try {
    select(window.localStorage.getItem(key));
  } catch {
    select('light');
  }

  document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-theme-toggle]');
    if (!toggle) return;

    const update = () => toggle.setAttribute('aria-pressed', String(root.dataset.theme === 'dark'));
    update();
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
      select(root.dataset.theme === 'dark' ? 'light' : 'dark');
      try {
        window.localStorage.setItem(key, root.dataset.theme);
      } catch {
        // The current page still works when storage is unavailable.
      }
      update();
    });
    window.addEventListener('storage', (event) => {
      if (event.key === key || event.key === null) {
        select(event.newValue);
        update();
      }
    });
  }, { once: true });
})();
