<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';

$upcoming = bcn_upcoming_events();
$next = bcn_next_event();
$price = bcn_min_upcoming_price();
$priceLabel = $price !== null ? bcn_price_label($price) : '';
$gallery = array_slice(bcn_gallery_items(), 0, 9);
$image = bcn_show_image();

bcn_head([
    'title' => 'Comedy München: Live Stand-up im Backstage | Tickets',
    'description' => 'Stand-up Comedy München: Die Backstage Comedy Night bringt jeden Monat mehrere Comedians ins Backstage. Nächste Shows, Tickets ' . ($priceLabel ?: 'im Vorverkauf') . '.',
    'canonical' => BCN_SITE_URL . '/',
    'bodyClass' => '',
    'preloadHero' => true,
    'jsonld' => [
        bcn_site_graph(),
        bcn_breadcrumb_schema([['name' => 'Backstage Comedy Night München', 'url' => BCN_SITE_URL . '/']]),
        bcn_item_list_schema($upcoming, 'Nächste Comedy Shows in München'),
    ],
]);
bcn_header('home');
?>
  <main>
    <section class="hero" aria-labelledby="hero-heading">
      <div class="hero-bg" aria-hidden="true"></div>
      <div class="hero-spotlight" aria-hidden="true"></div>
      <div class="hero-content">
        <span class="hero-eyebrow">Backstage Comedy Night · München · Monatlich</span>
        <h1 class="hero-title" id="hero-heading">
          <span class="hero-line line-1">Comedy in München</span>
          <span class="hero-line line-2">– live im Backstage</span>
        </h1>
        <p class="hero-sub">Stand-up Comedy München: einmal im Monat mehrere Comedians, neue Sets und echte Clubatmosphäre im Backstage. Tickets <?= $priceLabel ? bcn_h($priceLabel) : 'im Vorverkauf' ?>.</p>
        <?php if ($next): ?>
        <p class="hero-next-show">
          <strong>Nächste Show:</strong> <?= bcn_h(bcn_format_weekday_date($next['startAt'])) ?>
          · Einlass <?= bcn_h(bcn_format_time($next['doorsAt'])) ?> Uhr
          · <?= bcn_h(bcn_price_label((float) $next['minPrice'])) ?>
        </p>
        <a id="heroCountdown" href="<?= bcn_h($next['ticketUrl']) ?>" target="_blank" rel="noopener noreferrer" class="hero-countdown js-ticket-cta" data-event-id="<?= bcn_h($next['id']) ?>" data-event-name="<?= bcn_h($next['name']) ?>" data-event-date="<?= bcn_h($next['date']) ?>" data-ticket-provider="snapticket" data-start="<?= bcn_h($next['startIso']) ?>" data-end="<?= bcn_h($next['endIso']) ?>" data-soldout="<?= !empty($next['soldOut']) ? '1' : '0' ?>" data-ticket-url="<?= bcn_h($next['ticketUrl']) ?>">
          <span class="countdown-label" id="countdownLabel">Nächste Show am <?= bcn_h(bcn_format_weekday_date($next['startAt'])) ?></span>
          <span class="countdown-timer" id="countdownTimer" role="timer" aria-live="polite">
            <span class="countdown-unit"><span class="countdown-value" id="cdDays">–</span><span class="countdown-name">Tage</span></span>
            <span class="countdown-sep" aria-hidden="true">:</span>
            <span class="countdown-unit"><span class="countdown-value" id="cdHours">–</span><span class="countdown-name">Std</span></span>
            <span class="countdown-sep" aria-hidden="true">:</span>
            <span class="countdown-unit"><span class="countdown-value" id="cdMins">–</span><span class="countdown-name">Min</span></span>
            <span class="countdown-sep" aria-hidden="true">:</span>
            <span class="countdown-unit"><span class="countdown-value" id="cdSecs">–</span><span class="countdown-name">Sek</span></span>
          </span>
          <span class="countdown-cta" id="countdownCta">Tickets sichern →</span>
        </a>
        <div class="hero-actions">
          <?= bcn_ticket_button($next, 'Tickets sichern', 'btn btn-primary pulse') ?>
          <a href="/termine/" class="btn btn-secondary">Nächste Termine ansehen</a>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <div class="stats-bar" aria-label="Fakten zur Show">
      <div class="stats-inner">
        <div class="stat-item"><span class="stat-number">1×</span><span class="stat-label">Comedy Show monatlich in München</span></div>
        <div class="stat-item"><span class="stat-number">5+</span><span class="stat-label">Stand-up Comedians pro Show</span></div>
        <div class="stat-item"><span class="stat-number">100%</span><span class="stat-label">Lachflash-Garantie – oder Geld zurück</span></div>
      </div>
    </div>

    <section class="shows-section section" id="shows" aria-labelledby="shows-heading">
      <div class="container">
        <div class="shows-header">
          <div>
            <span class="section-label">Nächste Termine</span>
            <h2 id="shows-heading">Nächste Comedy Shows in München</h2>
          </div>
        </div>
        <div class="shows-grid" id="showsGrid" data-ssr="1">
          <?php foreach ($upcoming as $event) { echo bcn_render_show_card($event); } ?>
        </div>
        <div class="gallery-cta">
          <a href="/termine/" class="btn btn-secondary">Alle Termine mit Details ansehen →</a>
        </div>
      </div>
    </section>

    <section class="about-section" id="ueber-uns" aria-labelledby="about-heading">
      <div class="container">
        <div class="about-grid">
          <div class="about-quote-wrap" aria-hidden="true"><span class="about-quote-mark">&ldquo;</span></div>
          <div class="about-content">
            <span class="section-label">Die Show</span>
            <h2 id="about-heading">Was dich bei der Backstage Comedy Night erwartet</h2>
            <p>Die Backstage Comedy Night ist die monatliche Stand-up Comedy Show in München. Mehrere Comedians teilen sich den Abend – jeder mit eigenem Stil, eigenem Material und rund 15 Minuten Bühnenzeit. Erfahrene Acts aus der Münchner Szene treffen auf neue Stimmen.</p>
            <p>Keine klassische Open-Mic-Lotterie, sondern eine kuratierte Mixed Show mit wechselndem Line-up. Club-Atmosphäre statt Theaterbestuhlung: Die Bühne ist nah am Publikum, die Bar ist im Saal. Deutschsprachige Stand-up Comedy im Backstage München.</p>
            <ul class="about-features" role="list">
              <li class="feature-item">Deutschsprachige Stand-up Comedy pur</li>
              <li class="feature-item">Neue Stand-up Acts jeden Monat in München</li>
              <li class="feature-item">Einzigartige Stimmung im Backstage München</li>
              <li class="feature-item">Monatliche Comedy Show im Backstage München</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="team-section section" id="team" aria-labelledby="team-heading">
      <div class="container">
        <span class="section-label">Organisatoren</span>
        <h2 id="team-heading">Die Köpfe hinter der Backstage Comedy Night</h2>
        <div class="team-grid">
          <article class="team-card">
            <div class="team-photo-wrap">
              <img src="/assets/img/yahya.webp" alt="Yahya Pervaiz – Comedian und Co-Founder der Backstage Comedy Night München" width="600" height="800" loading="lazy" />
            </div>
            <h3 class="team-name">Yahya Pervaiz</h3>
            <p class="team-role">Co-Founder · Steh auf Comedy Freising</p>
            <p class="team-bio">Yahya bringt frischen Wind aus Freising nach München. Mit Steh auf Comedy hat er eine Stand-up-Reihe in der Region aufgebaut – und organisiert die Backstage Comedy Night in München.</p>
            <div class="team-social"><a href="https://www.instagram.com/yahya.pervaiz/" target="_blank" rel="noopener noreferrer" class="social-link">@yahya.pervaiz</a></div>
          </article>
          <article class="team-card">
            <div class="team-photo-wrap">
              <img src="/assets/img/bilal.webp" alt="Bilal Mohammed – Comedian, Moderator und Co-Founder der Backstage Comedy Night München" width="600" height="800" loading="lazy" />
            </div>
            <h3 class="team-name">Bilal Mohammed</h3>
            <p class="team-role">Co-Founder · Geistesblitz Comedy</p>
            <p class="team-bio">Bilal ist Stand-up-Comedian und Moderator der Münchner Comedy-Szene. Als Gründer von Geistesblitz Comedy hält er die Backstage Comedy Night als Host zusammen.</p>
            <div class="team-social"><a href="https://www.instagram.com/bilal.comedy/" target="_blank" rel="noopener noreferrer" class="social-link">@bilal.comedy</a></div>
          </article>
        </div>
      </div>
    </section>

    <section class="gallery-section" id="galerie" aria-labelledby="gallery-heading">
      <div class="container">
        <div class="gallery-header">
          <span class="section-label">Impressionen</span>
          <h2 id="gallery-heading">Atmosphäre – Eindrücke aus unseren Comedy Shows in München</h2>
        </div>
        <div class="gallery-masonry" id="galleryPreview" data-ssr="1" aria-label="Galerie Vorschau">
          <?php foreach ($gallery as $item): ?>
          <figure class="gallery-item">
            <img src="/assets/galerie/webp/<?= bcn_h($item['webp']) ?>" alt="<?= bcn_h($item['alt']) ?>" loading="lazy" width="800" height="600" />
            <figcaption class="gallery-caption"><?= bcn_h($item['caption']) ?></figcaption>
          </figure>
          <?php endforeach; ?>
        </div>
        <div class="gallery-cta">
          <a href="/galerie.html" class="btn btn-secondary">Alle Fotos ansehen</a>
        </div>
      </div>
    </section>

    <section class="location-section section" id="location" aria-labelledby="location-heading">
      <div class="container">
        <div class="location-grid">
          <div class="location-info">
            <span class="section-label">Location</span>
            <h2 id="location-heading">Comedy im Backstage München</h2>
            <ul class="location-items" role="list">
              <li class="location-item"><div class="location-text"><strong>Adresse</strong><span>Reitknechtstr. 6, 80639 München</span></div></li>
              <li class="location-item"><div class="location-text"><strong>Anreise ÖPNV</strong><span>S-Bahn Hirschgarten (S3/S4/S6/S8) – ca. 5 Min. Fußweg</span></div></li>
              <li class="location-item"><div class="location-text"><strong>Parken</strong><span>Parkplätze auf dem Backstage-Gelände vorhanden</span></div></li>
              <li class="location-item"><div class="location-text"><strong>Zeiten</strong><span>Einlass: 19:00 Uhr · Showstart: 20:00 Uhr</span></div></li>
              <li class="location-item"><div class="location-text"><strong>Barrierefreiheit</strong><span>Barrierefrei zugänglich</span></div></li>
            </ul>
            <p style="margin-top:1.5rem;">Mehr zur Location: <a href="/backstage-muenchen-comedy/" style="color:var(--accent);">Comedy im Backstage München</a>.</p>
          </div>
          <div>
            <div class="location-map-wrap" id="mapWrap">
              <button type="button" class="btn btn-secondary" id="loadMapBtn">Karte laden</button>
              <p class="map-privacy">Die Karte wird erst nach Klick geladen. Dabei können Daten an Google übertragen werden. <a href="/datenschutz.html">Datenschutz</a>.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="fuer-wen" aria-labelledby="audience-heading">
      <div class="container" style="max-width:860px;">
        <span class="section-label">Für wen?</span>
        <h2 id="audience-heading">Für wen ist die Show?</h2>
        <p>Für Dates, Freundesgruppen, Geburtstage, JGAs oder den Teamabend. Die Show ist auf Deutsch, ab 18 Jahren und dauert rund zwei Stunden. Location: <a href="/backstage-muenchen-comedy/" style="color:var(--accent);">Comedy im Backstage</a>. Gruppen: <a href="/gruppen-firmenevents/" style="color:var(--accent);">Gruppenbesuche</a>. Eigene Firmenshow: <a href="/comedians-firmenevents-muenchen/" style="color:var(--accent);">Firmenevents München</a>.</p>
        <h2 style="margin-top:3rem;">Tickets für die Backstage Comedy Night</h2>
        <p>Tickets gibt es <?= $priceLabel ? bcn_h($priceLabel) : 'im Vorverkauf' ?> über Snapticket. Alles Weitere auf der <a href="/tickets/" style="color:var(--accent);">Ticket-Seite</a>.</p>
        <?php if ($next): ?><div style="margin-top:1.5rem;"><?= bcn_ticket_button($next, 'Tickets für den ' . bcn_format_short_date($next['startAt']) . ' sichern') ?></div><?php endif; ?>
      </div>
    </section>

    <section class="faq-section" id="faq" aria-labelledby="faq-heading">
      <div class="container">
        <div class="faq-header">
          <span class="section-label">FAQ</span>
          <h2 id="faq-heading">Häufige Fragen zu Stand-up Comedy in München</h2>
        </div>
        <div class="faq-list" role="list">
          <?php
          $faqs = [
            ['In welcher Sprache ist die Stand-up Comedy Show?', 'Die Backstage Comedy Night ist auf Deutsch.'],
            ['Wie lange dauert die Comedy Show in München?', 'Die Show dauert ca. 2 Stunden inklusive einer kurzen Pause.'],
            ['Gibt es ein Mindestalter?', 'Die Show ist ab 18 Jahren. Bitte bring einen gültigen Ausweis mit.'],
            ['Wo kaufe ich Tickets?', 'Tickets gibt es über den Button „Tickets sichern“ bzw. bei Snapticket. ' . ($priceLabel ? 'Tickets ' . $priceLabel . '.' : '')],
            ['Gibt es Tickets an der Abendkasse?', 'Wenn die Show nicht ausverkauft ist, ja. Der Vorverkauf ist zuverlässiger.'],
            ['Wie komme ich zum Backstage München?', 'Reitknechtstr. 6, 80639 München. S-Bahn Hirschgarten, ca. 5 Min. Fußweg.'],
            ['Wie oft findet die Show statt?', 'Einmal im Monat im Backstage München. Die aktuellen Termine stehen unter /termine/.'],
            ['Was kostet die Show?', $priceLabel ? 'Tickets gibt es ' . $priceLabel . ' im Vorverkauf.' : 'Den aktuellen Preis siehst du auf der Ticketseite und bei Snapticket.'],
            ['Ist die Backstage Comedy Night ein Open Mic?', 'Nein. Es ist eine kuratierte Mixed Show mit mehreren Comedians.'],
          ];
          foreach ($faqs as $faq): ?>
          <div class="faq-item" role="listitem">
            <button class="faq-question" aria-expanded="false"><?= bcn_h($faq[0]) ?></button>
            <div class="faq-answer" role="region"><p><?= bcn_h($faq[1]) ?></p></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="contact-section section" id="kontakt" aria-labelledby="contact-heading">
      <div class="container">
        <span class="section-label">Kontakt</span>
        <h2 id="contact-heading">Kontakt – Backstage Comedy Night München</h2>
        <p>Fragen zur Show, Kooperationen oder Buchungen? Meld dich einfach.</p>
        <a href="mailto:<?= bcn_h(BCN_EMAIL) ?>" class="contact-email"><?= bcn_h(BCN_EMAIL) ?></a>
        <div class="contact-socials">
          <a href="<?= bcn_h(BCN_INSTAGRAM) ?>" target="_blank" rel="noopener noreferrer" class="contact-social-link">@backstage.comedy.night</a>
        </div>
      </div>
    </section>
  </main>
<?php
bcn_footer();
