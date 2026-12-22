'use strict';

/**
 * Nach Cookie-Zustimmung: Google Consent Mode freigeben + Matomo laden.
 * Das Google-Tag (AW-18538304027) liegt immer im <head> (Consent Mode default = denied).
 */
(function (w) {
  var MATOMO_URL = '//matomo.yahyapervaiz.com/';
  var MATOMO_SITE = '3';

  function loadMatomo() {
    if (w.__bcnMatomoLoaded) return;
    w.__bcnMatomoLoaded = true;
    var _paq = (w._paq = w._paq || []);
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    _paq.push(['setTrackerUrl', MATOMO_URL + 'matomo.php']);
    _paq.push(['setSiteId', MATOMO_SITE]);
    var d = document;
    var g = d.createElement('script');
    var s = d.getElementsByTagName('script')[0];
    g.async = true;
    g.src = MATOMO_URL + 'matomo.js';
    if (s && s.parentNode) s.parentNode.insertBefore(g, s);
    else d.head.appendChild(g);
  }

  function grantGoogleConsent() {
    if (typeof w.gtag !== 'function') return;
    w.gtag('consent', 'update', {
      ad_storage: 'granted',
      ad_user_data: 'granted',
      ad_personalization: 'granted',
      analytics_storage: 'granted'
    });
  }

  w.bcnLoadMarketingTags = function () {
    if (w.localStorage.getItem('bcn_cookie_consent') !== 'accepted') return;
    grantGoogleConsent();
    loadMatomo();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      w.bcnLoadMarketingTags();
    });
  } else {
    w.bcnLoadMarketingTags();
  }
})(window);
