(() => {
  'use strict';

  const admin = document.querySelector('.connectcue-admin');
  if (!admin) return;

  const activateTab = (name) => {
    admin.querySelectorAll('[data-settings-tab]').forEach((button) => {
      const active = button.dataset.settingsTab === name;
      button.classList.toggle('is-active', active);
      button.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    admin.querySelectorAll('[data-settings-panel]').forEach((panel) => {
      const active = panel.dataset.settingsPanel === name;
      panel.classList.toggle('is-active', active);
      panel.hidden = !active;
    });
    try { window.localStorage.setItem('connectcueSettingsTab', name); } catch (error) {}
  };

  const tabButtons = admin.querySelectorAll('[data-settings-tab]');
  if (tabButtons.length) {
    tabButtons.forEach((button) => button.addEventListener('click', () => activateTab(button.dataset.settingsTab)));
    try {
      const saved = window.localStorage.getItem('connectcueSettingsTab');
      if (saved && admin.querySelector(`[data-settings-tab="${saved}"]`)) activateTab(saved);
    } catch (error) {}
  }

  const preview = admin.querySelector('.connectcue-preview');
  const previewData = admin.querySelector('#connectcue-preview-data');
  if (preview && previewData) {
    admin.querySelectorAll('[data-preview-state]').forEach((button) => {
      button.addEventListener('click', () => {
        const state = button.dataset.previewState;
        admin.querySelectorAll('[data-preview-state]').forEach((item) => item.classList.toggle('is-selected', item === button));
        preview.dataset.state = state;
        const title = previewData.dataset[`${state}Title`] || '';
        const message = previewData.dataset[`${state}Message`] || '';
        preview.querySelector('[data-preview-title]').textContent = title;
        preview.querySelector('[data-preview-message]').textContent = message;
      });
    });
  }

  admin.querySelectorAll('input[type="color"]').forEach((input) => {
    input.addEventListener('input', () => {
      const code = input.parentElement?.querySelector('code');
      if (code) code.textContent = input.value.toUpperCase();
    });
  });

  const copyButton = admin.querySelector('[data-copy-system-report]');
  const report = admin.querySelector('#connectcue-system-report');
  if (copyButton && report) {
    copyButton.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(report.value);
        const original = copyButton.textContent;
        copyButton.textContent = copyButton.dataset.copiedLabel || 'Copied';
        window.setTimeout(() => { copyButton.textContent = original; }, 1600);
      } catch (error) {
        report.classList.remove('screen-reader-text');
        report.select();
      }
    });
  }
})();
