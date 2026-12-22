'use strict';

(function () {
  function track(name, params) {
    try {
      const payload = Object.assign({ brand: 'backstage' }, params || {});
      if (window._paq) window._paq.push(['trackEvent', 'conversion', name, JSON.stringify(payload)]);
      if (typeof window.gtag === 'function') window.gtag('event', name, payload);
    } catch (_) { /* optional */ }
  }

  function init() {
    const form = document.getElementById('bcnInquiryForm');
    if (!form) return;
    const status = document.getElementById('bcnInquiryStatus');
    const submitBtn = form.querySelector('[type="submit"]');
    let started = false;

    const params = new URLSearchParams(location.search);
    const pre = params.get('type');
    const select = document.getElementById('inquiryType');
    if (select && pre) select.value = pre;

    form.addEventListener('focusin', () => {
      if (started) return;
      started = true;
      track('firmenevent_form_start', { page: location.pathname });
    }, { once: true });

    document.querySelectorAll('[data-inquiry-type]').forEach((el) => {
      el.addEventListener('click', () => {
        const type = el.getAttribute('data-inquiry-type');
        if (select && type) select.value = type;
        track(el.getAttribute('data-track') || 'firmenevent_cta_click', {
          inquiryType: type,
          position: el.getAttribute('data-cta-position') || 'unknown',
        });
      });
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!status || !submitBtn) return;
      status.hidden = false;
      status.className = 'form-status';
      status.textContent = 'Anfrage wird gesendet …';
      submitBtn.disabled = true;

      const fd = new FormData(form);
      const payload = {
        name: String(fd.get('name') || '').trim(),
        company: String(fd.get('company') || '').trim(),
        email: String(fd.get('email') || '').trim(),
        phone: String(fd.get('phone') || '').trim(),
        inquiryType: String(fd.get('inquiryType') || '').trim(),
        message: String(fd.get('message') || '').trim(),
        eventDate: String(fd.get('eventDate') || '').trim(),
        location: String(fd.get('location') || '').trim(),
        guests: String(fd.get('guests') || '').trim(),
        occasion: String(fd.get('occasion') || '').trim(),
        artists: String(fd.get('artists') || '').trim(),
        budget: String(fd.get('budget') || '').trim(),
        website: String(fd.get('website') || '').trim(),
        consent: fd.get('consent') === 'on' || fd.get('consent') === '1',
      };

      track('firmenevent_form_submit', { inquiryType: payload.inquiryType });

      try {
        const res = await fetch('/api/inquiry.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok) {
          status.className = 'form-status is-error';
          status.textContent = data.message || 'Senden fehlgeschlagen. Bitte an haha@backstage-comedy.de schreiben.';
          submitBtn.disabled = false;
          return;
        }
        status.className = 'form-status is-success';
        status.textContent = data.message || 'Danke! Wir melden uns.';
        form.reset();
        track('firmenevent_form_success', { inquiryType: payload.inquiryType });
      } catch (_) {
        status.className = 'form-status is-error';
        status.textContent = 'Netzwerkfehler. Bitte direkt an haha@backstage-comedy.de schreiben.';
      }
      submitBtn.disabled = false;
    });
  }

  document.addEventListener('DOMContentLoaded', init);
})();
