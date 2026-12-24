/* Shared authentication interaction: accessible password visibility. */
window.MiniMatesAuth = {
  initializePasswordVisibility(root) {
    root?.querySelectorAll('[data-password-toggle]').forEach((button) => {
      const input = document.getElementById(button.dataset.passwordToggle);
      if (!input) return;
      const label = button.getAttribute('aria-label').replace(/^Show /, '');
      button.addEventListener('click', () => {
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.textContent = visible ? 'Hide' : 'Show';
        button.setAttribute('aria-pressed', String(visible));
        button.setAttribute('aria-label', `${visible ? 'Hide' : 'Show'} ${label}`);
      });
    });
  },
};

// Keep the original in-place switch and history behavior while each URL renders
// an independent page. Ordinary links still work when JavaScript is unavailable.
(() => {
  const pages = new Map();
  let currentUrl = location.href;
  let navigation;
  let focusTimer;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function capturePage(root = document) {
    const main = root.querySelector('.mm-auth-main');
    const style = root.querySelector('link[data-feature-style]');
    const script = root.querySelector('script[data-feature-script]');
    if (!main || !style || !script) throw new Error('Incomplete authentication page.');
    return { main, title: root.title, style: style.cloneNode(), script: script.cloneNode() };
  }

  async function showPage(url, push) {
    navigation?.abort();
    const request = new AbortController();
    navigation = request;
    clearTimeout(focusTimer);
    try {
      let page = pages.get(url.href);
      if (!page) {
        const response = await fetch(url, { signal: request.signal });
        if (!response.ok || response.redirected) throw new Error('Authentication navigation failed.');
        page = capturePage(new DOMParser().parseFromString(await response.text(), 'text/html'));
      }
      if (request.signal.aborted) return;
      const style = page.style.cloneNode();
      await new Promise((resolve, reject) => {
        style.onload = resolve;
        style.onerror = reject;
        document.head.append(style);
      });
      if (request.signal.aborted) {
        style.remove();
        return;
      }
      pages.set(currentUrl, capturePage());
      document.querySelectorAll('link[data-feature-style]').forEach((old) => {
        if (old !== style) old.remove();
      });
      document.querySelector('.mm-auth-main').replaceWith(page.main);
      document.title = page.title;
      currentUrl = url.href;
      if (push) history.pushState({}, '', url);
      document.querySelector('script[data-feature-script]')?.remove();
      // Parsed script nodes are inert; create a fresh element to initialize the incoming feature.
      const script = document.createElement('script');
      for (const attribute of page.script.attributes) script.setAttribute(attribute.name, attribute.value);
      script.onerror = () => location.assign(url);
      document.head.append(script);
      document.dispatchEvent(new Event('minimates:auth-view'));
      focusTimer = setTimeout(() => {
        if (!document.querySelector('[data-form-errors]')) {
          document.querySelector('.mm-form-panel h1')?.focus({ preventScroll: true });
        }
      }, reducedMotion.matches ? 0 : 740);
    } catch (error) {
      if (!request.signal.aborted) location.assign(url);
    }
  }

  document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-auth-view]');
    if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    const url = new URL(link.href);
    if (url.origin !== location.origin || url.href === location.href) return;
    event.preventDefault();
    showPage(url, true);
  });
  window.addEventListener('popstate', () => showPage(new URL(location.href), false));
})();
