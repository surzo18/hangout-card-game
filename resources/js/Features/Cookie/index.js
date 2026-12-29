export function initCookieConsent() {
  const modal = document.getElementById('cookie-modal');
  if (!modal) return;

  const acceptAllBtn = modal.querySelector('.cookie-accept-all');
  const rejectAllBtn = modal.querySelector('.cookie-reject-all');
  const saveBtn = modal.querySelector('.cookie-save');
  const analyticsCb = modal.querySelector('#analytics-cookies');
  const marketingCb = modal.querySelector('#marketing-cookies');
  const settingsLink = document.getElementById('cookie-settings-link');

  analyticsCb.checked = getCookie('analyticsCookies') === 'true';
  marketingCb.checked = getCookie('marketingCookies') === 'true';

  if (!getCookie('cookiesAccepted')) {
    showModal();
  }

  settingsLink?.addEventListener('click', (e) => {
    e.preventDefault();
    showModal();
  });

  window.openCookieSettings = showModal;

  acceptAllBtn?.addEventListener('click', () => {
    analyticsCb.checked = true;
    marketingCb.checked = true;
    savePreferences();
  });

  rejectAllBtn?.addEventListener('click', () => {
    analyticsCb.checked = false;
    marketingCb.checked = false;
    savePreferences();
  });

  saveBtn?.addEventListener('click', savePreferences);

  function savePreferences() {
    setCookie('analyticsCookies', analyticsCb.checked ? 'true' : 'false', 365);
    setCookie('marketingCookies', marketingCb.checked ? 'true' : 'false', 365);
    setCookie('cookiesAccepted', 'true', 365);
    hideModal();
  }

  function showModal() {
    modal.classList.remove('d-none');
    modal.classList.add('d-flex');
  }

  function hideModal() {
    modal.classList.remove('d-flex');
    modal.classList.add('d-none');
  }

  function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    const expires = 'expires=' + date.toUTCString();
    document.cookie = `${name}=${value};${expires};path=/;SameSite=Strict;`;
  }

  function getCookie(name) {
    const nameEQ = name + '=';
    const cookies = document.cookie.split(';').map((c) => c.trim());
    for (const cookie of cookies) {
      if (cookie.indexOf(nameEQ) === 0) {
        return cookie.substring(nameEQ.length);
      }
    }
    return null;
  }
}
