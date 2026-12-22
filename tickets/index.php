<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';

$upcoming = bcn_upcoming_events();
$next = bcn_next_event();
$price = bcn_min_upcoming_price();
$priceLabel = $price !== null ? bcn_price_label($price) : '';

bcn_head([
    'title' => 'Comedy Tickets München | Backstage Comedy Night im Backstage',
    'description' => 'Tickets für Stand-up Comedy in München: nächster Termin, Preis ' . ($priceLabel ?: '') . ' und Vorverkauf über Snapticket.',
    'canonical' => BCN_SITE_URL . '/tickets/',
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => 'Tickets', 'url' => BCN_SITE_URL . '/tickets/'],
        ]),
        bcn_item_list_schema($upcoming, 'Ticketbare Comedy Shows in München'),
    ],
]);
bcn_header('tickets');
?>
  <main>
    <div class="page-hero">
      <div class="container">
        <?php bcn_breadcrumb([['name' => 'Startseite', 'href' => '/'], ['name' => 'Tickets']]); ?>
        <span class="section-label">Tickets</span>
        <h1>Comedy Tickets für München</h1>
        <p>Tickets für die Backstage Comedy Night gibt es <?= $priceLabel ? bcn_h($priceLabel) : 'im Vorverkauf' ?> über Snapticket – digital und übertragbar.</p>
        <?php if ($next): ?>
          <p class="hero-next-show"><strong>Nächster Termin:</strong> <?= bcn_h(bcn_format_weekday_date($next['startAt'])) ?> · <?= bcn_h(bcn_price_label((float) $next['minPrice'])) ?></p>
          <?= bcn_ticket_button($next, 'Tickets für den ' . bcn_format_short_date($next['startAt']) . ' sichern') ?>
        <?php endif; ?>
      </div>
    </div>
    <section class="section">
      <div class="container" style="max-width:860px;">
        <h2>Verfügbare Termine</h2>
        <div class="event-list">
          <?php foreach ($upcoming as $event) { echo bcn_render_event_card($event); } ?>
        </div>
        <h2 style="margin-top:3rem;">So funktioniert der Ticketkauf</h2>
        <p>Der Vorverkauf läuft über Snapticket. Termin wählen, „Tickets sichern“ klicken und im Shop buchen. Das Ticket kommt per E-Mail.</p>
        <p>Ein Ticket kostet <?= $priceLabel ? bcn_h($priceLabel) : 'den aktuell ausgewiesenen Preis' ?>. Einlass ist eine Stunde vor Showbeginn. Ob Restkarten an der Abendkasse verfügbar sind, hängt vom jeweiligen Termin ab.</p>
        <div class="page-cta-row">
          <?php if ($next) { echo bcn_ticket_button($next, 'Tickets für den nächsten Termin sichern'); } ?>
          <a href="/termine/" class="btn btn-secondary">Alle Termine ansehen</a>
          <a href="/gruppen-firmenevents/" class="btn btn-secondary">Gruppenanfrage stellen</a>
        </div>
      </div>
    </section>
  </main>
<?php
bcn_footer();
