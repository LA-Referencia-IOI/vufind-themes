(() => {
  'use strict';
  function init() {
    document.querySelectorAll('.lr-sheet').forEach(sheet => {
      if (sheet.dataset.lrReady) return;
      sheet.dataset.lrReady = '1';
      const notice = sheet.querySelector('.lr-notice');
      let timer;
      sheet.querySelectorAll('[data-lr-dialog]').forEach(button => {
        button.onclick = () => document.getElementById(button.getAttribute('aria-controls')).showModal();
      });
      sheet.querySelectorAll('[data-lr-copy]').forEach(button => {
        button.onclick = async () => {
          const raw = button.dataset.lrCopy;
          const value = button.closest('.lr-bar') ? new URL(raw, document.baseURI).href : raw;
          try {
            await navigator.clipboard.writeText(value);
            notice.textContent = notice.dataset.copied;
            clearTimeout(timer);
            timer = setTimeout(() => { notice.textContent = ''; }, 2000);
          } catch {
            window.prompt(button.getAttribute('aria-label'), value);
          }
        };
      });
      sheet.querySelectorAll('[data-lr-expand]').forEach(button => {
        const summary = button.parentElement.querySelector('#lr-abstract');
        const target = summary || button.parentElement;
        const initial = button.textContent;
        const toggle = open => {
          target.classList.toggle('lr-short', !open);
          button.setAttribute('aria-expanded', String(open));
          button.textContent = open ? button.dataset.less : initial;
          button.hidden = Boolean(summary && !open && summary.scrollHeight <= summary.clientHeight + 1);
        };
        toggle(false);
        button.onclick = () => toggle(target.classList.contains('lr-short'));
        if (summary && window.ResizeObserver) {
          new ResizeObserver(() => {
            if (summary.classList.contains('lr-short')) {
              button.hidden = summary.scrollHeight <= summary.clientHeight + 1;
            }
          }).observe(summary);
        }
      });
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
