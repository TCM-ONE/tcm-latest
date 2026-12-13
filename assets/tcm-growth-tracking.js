(() => {
  'use strict';

  document.addEventListener('click', (event) => {
    const link = event.target instanceof Element && event.target.closest('a');
    if (!link || typeof window.gtag !== 'function') return;

    const whatsapp = link.hasAttribute('data-growth-whatsapp');
    const brochure = link.hasAttribute('download') && link.origin === window.location.origin
      ? link.pathname.match(/\/courses\/([a-z0-9-]+)\/brochure$/)
      : null;
    if (!whatsapp && !brochure) return;

    try {
      const consent = JSON.parse(localStorage.getItem('tcm_cookie_consent_v1') || 'null');
      if (consent?.analytics !== true) return;
    } catch {
      return;
    }

    window.gtag('event', whatsapp ? 'whatsapp_click' : 'syllabus_download', {
      course_slug: whatsapp ? link.dataset.course : brochure[1],
      market_page: whatsapp ? link.dataset.market || 'general' : 'general',
      cta_position: whatsapp ? link.dataset.placement : 'course_brochure',
      page_location: window.location.origin + window.location.pathname,
      page_referrer: '',
    });
  });
})();
