(() => {
  const storageKey = 'lr.results.mode';
  function init() {
    const root = document.querySelector('.lr-results');
    if (!root) return;
    const controls = root.querySelector('.lr-modes');
    // Use the theme's drawer when configured. Otherwise limit Bootstrap's drawer to this list.
    const sidebar = document.querySelector('#search-sidebar');
    const toggle = root.querySelector('.search-filter-toggle:not([data-toggle])');
    if (toggle && sidebar && window.bootstrap?.Offcanvas) {
      const close = sidebar.querySelector('.close-offcanvas');
      const mobile = matchMedia('(max-width:767px)');
      const adapt = () => {
        if (!mobile.matches) bootstrap.Offcanvas.getInstance(sidebar)?.hide();
        sidebar.classList.toggle('offcanvas', mobile.matches);
        sidebar.classList.toggle('offcanvas-end', mobile.matches);
      };
      adapt();
      mobile.addEventListener('change', adapt);
      toggle.addEventListener('click', event => {
        if (!mobile.matches) return;
        event.preventDefault();
        sidebar.tabIndex = -1;
        bootstrap.Offcanvas.getOrCreateInstance(sidebar).show();
      });
      close?.addEventListener('click', () => bootstrap.Offcanvas.getInstance(sidebar)?.hide());
      sidebar.addEventListener('hidden.bs.offcanvas', () => {
        sidebar.setAttribute('role', 'region');
        toggle.focus({preventScroll:true});
      });
    }
    function setMode(mode) {
      root.classList.toggle('lr-compact', mode === 'compact');
      controls.querySelectorAll('button').forEach(button => {
        button.setAttribute('aria-pressed', String(mode === button.dataset.lrMode));
      });
    }
    if (controls) {
      let initial = 'bibliographic';
      try {
        if (sessionStorage.getItem(storageKey) === 'compact') initial = 'compact';
      } catch { /* Storage is optional. */ }
      setMode(initial);
      controls.hidden = false;
      controls.addEventListener('click', event => {
        const mode = event.target.closest('button')?.dataset.lrMode;
        if (!mode) return;
        setMode(mode);
        try { sessionStorage.setItem(storageKey, mode); } catch { /* Tab storage disabled. */ }
      });
    }
    // CSS also covers rows inserted by VuFind's AJAX pagination.
    root.classList.add('lr-ready');
    root.addEventListener('click', event => {
      const button = event.target.closest('.lr-expand');
      if (!button) return;
      const expanded = button.parentElement.classList.toggle('lr-expanded');
      button.setAttribute('aria-expanded', String(expanded));
      if (expanded) button.setAttribute('aria-label', button.dataset.less);
      else button.removeAttribute('aria-label');
    });
    document.querySelectorAll('#search-sidebar .lr-find').forEach(input => {
      const panel = input.parentElement;
      const normalize = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
      input.hidden = false;
      input.addEventListener('input', () => {
        const query = normalize(input.value.trim());
        let count = 0;
        panel.classList.toggle('lr-finding', !!query);
        panel.querySelectorAll('.facet-value').forEach(value => {
          const match = normalize(value.textContent).includes(query);
          value.closest('li').classList.toggle('lr-match', match && !!query);
          if (match) count++;
        });
        panel.querySelector('.lr-empty').hidden = !query || count > 0;
      });
    });
    document.querySelectorAll('#search-sidebar .lr-chart button').forEach(button => {
      button.addEventListener('click', () => {
        const form = button.form;
        form.elements.publishDatefrom.value = button.dataset.from;
        form.elements.publishDateto.value = button.dataset.to;
        form.requestSubmit();
      });
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
