<?php
declare(strict_types=1);

function bcn_nav_items(): array
{
    return [
        ['href' => '/termine/', 'label' => 'Termine', 'key' => 'termine'],
        ['href' => '/tickets/', 'label' => 'Tickets', 'key' => 'tickets'],
        ['href' => '/', 'label' => 'Stand-up', 'key' => 'standup'],
        ['href' => '/backstage-muenchen-comedy/', 'label' => 'Location', 'key' => 'location'],
        ['href' => '/gruppen-firmenevents/', 'label' => 'Gruppen', 'key' => 'gruppen'],
        ['href' => '/comedians-firmenevents-muenchen/', 'label' => 'Firmenevents', 'key' => 'firmenevents'],
        ['href' => '/galerie.html', 'label' => 'Galerie', 'key' => 'galerie'],
        ['href' => '/archiv/', 'label' => 'Archiv', 'key' => 'archiv'],
    ];
}

function bcn_head(array $page): void
{
    $title = $page['title'];
    $description = $page['description'];
    $canonical = $page['canonical'];
    $robots = $page['robots'] ?? 'index, follow, max-image-preview:large';
    $ogType = $page['ogType'] ?? 'website';
    $preloadHero = !empty($page['preloadHero']);
    ?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= bcn_h($title) ?></title>
  <meta name="description" content="<?= bcn_h($description) ?>" />
  <meta name="robots" content="<?= bcn_h($robots) ?>" />
  <meta name="language" content="de" />
  <meta name="theme-color" content="#0a0a0a" />
  <link rel="canonical" href="<?= bcn_h($canonical) ?>" />
  <meta name="google-site-verification" content="Fw_HdwenSF8C8XDW8YuGiYyNk21V403zkQA6jgo-6es" />
  <meta name="facebook-domain-verification" content="yy9ftv9f9qhc87eh6h01xbrfxeeemi" />
  <meta property="og:title" content="<?= bcn_h($title) ?>" />
  <meta property="og:description" content="<?= bcn_h($description) ?>" />
  <meta property="og:url" content="<?= bcn_h($canonical) ?>" />
  <meta property="og:type" content="<?= bcn_h($ogType) ?>" />
  <meta property="og:site_name" content="<?= bcn_h(BCN_SITE_NAME) ?>" />
  <meta property="og:image" content="<?= bcn_h(BCN_SITE_URL) ?>/assets/og-image.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Backstage Comedy Night München – Stand-up Comedy Show im Backstage" />
  <meta property="og:locale" content="de_DE" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= bcn_h($title) ?>" />
  <meta name="twitter:description" content="<?= bcn_h($description) ?>" />
  <meta name="twitter:image" content="<?= bcn_h(BCN_SITE_URL) ?>/assets/og-image.jpg" />
  <link rel="icon" href="/assets/favicon.ico" sizes="any" />
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml" />
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32.png" />
  <link rel="apple-touch-icon" href="/assets/apple-touch-icon.png" />
  <link rel="manifest" href="/site.webmanifest" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet" />
  <?php if ($preloadHero): ?>
  <link rel="preload" href="/assets/img/hero-mobile.webp" as="image" type="image/webp" media="(max-width: 768px)" fetchpriority="high" />
  <link rel="preload" href="/assets/img/hero-1280.webp" as="image" type="image/webp" media="(min-width: 769px)" fetchpriority="high" />
  <?php endif; ?>
  <link rel="stylesheet" href="/styles.css?v=<?= bcn_h(BCN_ASSET_VERSION) ?>" />
  <?php
    foreach ($page['jsonld'] ?? [] as $block) {
        echo bcn_json_ld($block) . "\n";
    }
  ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= bcn_h(BCN_ADS_ID) ?>"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('consent', 'default', {
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      analytics_storage: 'denied',
      wait_for_update: 500
    });
    gtag('js', new Date());
    gtag('config', '<?= bcn_h(BCN_ADS_ID) ?>');
  </script>
</head>
<body class="<?= bcn_h($page['bodyClass'] ?? 'subpage') ?>">
    <?php
}

function bcn_header(string $current = ''): void
{
    $isHome = $current === 'home';
    ?>
  <?php if ($isHome): ?>
  <div id="preloader" aria-hidden="true">
    <div class="preloader-logo">
      <img src="/assets/logo.png" alt="Backstage Comedy Night" width="180" height="48" />
    </div>
  </div>
  <?php endif; ?>
  <nav class="nav<?= $isHome ? '' : ' scrolled' ?>" role="navigation" aria-label="Hauptnavigation">
    <div class="nav-inner">
      <a href="/" class="nav-logo" aria-label="Backstage Comedy Night – Startseite">
        <img src="/assets/logo.png" alt="Backstage Comedy Night Logo" width="140" height="36" />
      </a>
      <ul class="nav-links" role="list">
        <?php if ($isHome): ?><li><a href="#shows">Shows</a></li><?php endif; ?>
        <?php foreach (bcn_nav_items() as $item): ?>
          <li><a href="<?= bcn_h($item['href']) ?>"<?= $current === $item['key'] ? ' aria-current="page"' : '' ?>><?= bcn_h($item['label']) ?></a></li>
        <?php endforeach; ?>
        <?php if ($isHome): ?><li><a href="#faq">FAQ</a></li><?php endif; ?>
      </ul>
      <a href="/tickets/" class="nav-cta">Tickets sichern</a>
      <button class="nav-hamburger" aria-label="Menü öffnen" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>
  <div class="nav-overlay" aria-hidden="true">
    <?php if ($isHome): ?><a href="#shows">Shows</a><?php endif; ?>
    <?php foreach (bcn_nav_items() as $item): ?>
      <a href="<?= bcn_h($item['href']) ?>"><?= bcn_h($item['label']) ?></a>
    <?php endforeach; ?>
    <?php if ($isHome): ?><a href="#faq">FAQ</a><?php endif; ?>
    <a href="/tickets/" class="nav-cta-overlay">Tickets sichern</a>
  </div>
    <?php
}

function bcn_footer(): void
{
    ?>
  <footer class="footer" aria-label="Footer">
    <div class="container">
      <div class="footer-inner">
        <a href="/" class="footer-logo" aria-label="Backstage Comedy Night – Startseite">
          <img src="/assets/logo.png" alt="Backstage Comedy Night" width="100" height="28" />
        </a>
        <p class="footer-center">
          © <?= date('Y') ?> Backstage Comedy Night · Stand-up Comedy München ·
          <a href="https://www.comedy-shows.de" target="_blank" rel="noopener noreferrer">Comedy Shows in Deutschland</a>
        </p>
        <nav class="footer-links" aria-label="Footer-Navigation">
          <a href="/termine/">Termine</a>
          <a href="/tickets/">Tickets</a>
          <a href="/archiv/">Archiv</a>
          <a href="/backstage-muenchen-comedy/">Location</a>
          <a href="/gruppen-firmenevents/">Gruppen</a>
          <a href="/comedians-firmenevents-muenchen/">Firmenevents</a>
          <a href="/impressum.html">Impressum</a>
          <a href="/datenschutz.html">Datenschutz</a>
        </nav>
      </div>
    </div>
  </footer>
  <div id="cookieBanner" class="cookie-banner" role="dialog" aria-modal="true" aria-labelledby="cookieTitle" aria-describedby="cookieDesc" hidden>
    <div class="cookie-inner">
      <div class="cookie-emoji" aria-hidden="true">🍪</div>
      <h2 class="cookie-title" id="cookieTitle">Wir backen Kekse.</h2>
      <p class="cookie-desc" id="cookieDesc">
        Nicht die leckeren – leider. Wir nutzen <strong>Matomo</strong> (Statistik) und <strong>Google Ads</strong> (Anzeigenmessung), um zu sehen, ob jemand außer unseren Müttern diese Seite besucht und ob unsere Werbung funktioniert.<br><br>
        <span style="font-size:0.8rem; color: var(--text-secondary);">Technisch notwendige Cookies sind immer aktiv. Mehr dazu in der <a href="/datenschutz.html" style="color:var(--accent);">Datenschutzerklärung</a>.</span>
      </p>
      <div class="cookie-actions">
        <button class="cookie-btn cookie-accept" id="cookieAccept">Alles klar, backt ruhig 🎉</button>
        <button class="cookie-btn cookie-decline" id="cookieDecline">Nur notwendige</button>
      </div>
    </div>
  </div>
  <div id="cookieOverlay" class="cookie-overlay" hidden></div>
  <script src="/main.js?v=<?= bcn_h(BCN_ASSET_VERSION) ?>" defer></script>
  <script src="/assets/analytics.js?v=<?= bcn_h(BCN_ASSET_VERSION) ?>"></script>
  <script>
    (function() {
      const CONSENT_KEY = 'bcn_cookie_consent';
      const banner = document.getElementById('cookieBanner');
      const overlay = document.getElementById('cookieOverlay');
      const consent = localStorage.getItem(CONSENT_KEY);
      function showBanner() {
        banner.hidden = false;
        overlay.hidden = true;
        setTimeout(() => banner.classList.add('visible'), 30);
      }
      function hideBanner() {
        banner.classList.remove('visible');
        overlay.hidden = true;
        document.body.style.overflow = '';
        setTimeout(() => { banner.hidden = true; }, 400);
      }
      document.getElementById('cookieAccept').addEventListener('click', function() {
        localStorage.setItem(CONSENT_KEY, 'accepted');
        hideBanner();
        if (typeof window.bcnLoadMarketingTags === 'function') window.bcnLoadMarketingTags();
      });
      document.getElementById('cookieDecline').addEventListener('click', function() {
        localStorage.setItem(CONSENT_KEY, 'declined');
        hideBanner();
      });
      if (!consent) setTimeout(showBanner, 1800);
    })();
  </script>
</body>
</html>
    <?php
}

function bcn_breadcrumb(array $crumbs): void
{
    echo '<nav class="breadcrumb" aria-label="Breadcrumb">';
    $last = count($crumbs) - 1;
    foreach ($crumbs as $i => $crumb) {
        if ($i > 0) {
            echo '<span aria-hidden="true">›</span>';
        }
        if ($i === $last || empty($crumb['href'])) {
            echo '<span aria-current="page">' . bcn_h($crumb['name']) . '</span>';
        } else {
            echo '<a href="' . bcn_h($crumb['href']) . '">' . bcn_h($crumb['name']) . '</a>';
        }
    }
    echo '</nav>';
}

function bcn_site_graph(): array
{
    return [
        '@context' => 'https://schema.org',
        '@graph' => [
            bcn_organization_schema(),
            bcn_website_schema(),
            bcn_event_series_schema(),
            bcn_place_schema(),
        ],
    ];
}
