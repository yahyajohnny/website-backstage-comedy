<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';

$next = bcn_next_event();
$price = bcn_min_upcoming_price();
$priceLabel = $price !== null ? bcn_price_label($price) : '';

bcn_head([
    'title' => 'Comedy im Backstage München | Backstage Comedy Night',
    'description' => 'Stand-up Comedy im Backstage München: Location, Anfahrt und der nächste Termin der Backstage Comedy Night.',
    'canonical' => BCN_SITE_URL . '/backstage-muenchen-comedy/',
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => 'Backstage München Comedy', 'url' => BCN_SITE_URL . '/backstage-muenchen-comedy/'],
        ]),
        [
            '@context' => 'https://schema.org',
            '@type' => 'Place',
            '@id' => BCN_SITE_URL . '/backstage-muenchen-comedy/#venue',
            'name' => 'Backstage München',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Reitknechtstr. 6',
                'addressLocality' => 'München',
                'postalCode' => '80639',
                'addressCountry' => 'DE',
            ],
        ],
    ],
]);
bcn_header('location');
?>
  <main>
    <div class="page-hero">
      <div class="container">
        <?php bcn_breadcrumb([['name' => 'Startseite', 'href' => '/'], ['name' => 'Backstage München Comedy']]); ?>
        <span class="section-label">Location</span>
        <h1>Comedy im Backstage München</h1>
        <p>Das Backstage ist eine feste Größe im Münchner Nachtleben – und einmal im Monat gehört die Bühne der Stand-up Comedy.</p>
        <?php if ($next) { echo bcn_ticket_button($next, 'Tickets für den ' . bcn_format_short_date($next['startAt']) . ' sichern'); } ?>
      </div>
    </div>
    <section class="section">
      <div class="container" style="max-width:860px;">
        <h2>Stand-up Comedy im Backstage: die Backstage Comedy Night</h2>
        <p>Die Backstage Comedy Night ist die monatliche Stand-up-Show im Backstage München. Mehrere Comedians teilen sich einen Abend. Keine klassische Open-Mic-Lotterie, sondern eine kuratierte Mixed Show mit wechselndem Line-up.</p>
        <h2>Adresse und Anfahrt</h2>
        <dl class="event-facts">
          <div><dt>Adresse</dt><dd>Backstage München, Reitknechtstr. 6, 80639 München</dd></div>
          <div><dt>S-Bahn</dt><dd>Station Hirschgarten (S3/S4/S6/S8), ca. 5 Minuten Fußweg</dd></div>
          <div><dt>Parken</dt><dd>Parkplätze direkt auf dem Backstage-Gelände</dd></div>
          <div><dt>Nächster Einlass</dt><dd><?= $next ? bcn_h(bcn_format_time($next['doorsAt'])) . ' Uhr · Beginn ' . bcn_h(bcn_format_time($next['startAt'])) . ' Uhr' : 'siehe Termine' ?></dd></div>
        </dl>
        <p><a href="https://maps.google.com/?q=Reitknechtstr.+6,+80639+M%C3%BCnchen" target="_blank" rel="noopener noreferrer">Route in Google Maps öffnen →</a></p>
        <h2>Der nächste Comedy-Termin im Backstage</h2>
        <div class="event-list"><?php if ($next) { echo bcn_render_event_card($next); } ?></div>
        <div class="page-cta-row">
          <a href="/tickets/" class="btn btn-primary">Tickets sichern<?= $priceLabel ? ' (' . bcn_h($priceLabel) . ')' : '' ?></a>
          <a href="/termine/" class="btn btn-secondary">Alle Termine ansehen</a>
          <a href="/galerie.html" class="btn btn-secondary">Fotos aus dem Backstage</a>
        </div>
      </div>
    </section>
  </main>
<?php
bcn_footer();
