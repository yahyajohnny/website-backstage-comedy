<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';

$upcoming = bcn_upcoming_events();
$price = bcn_min_upcoming_price();
$priceLabel = $price !== null ? bcn_price_label($price) : '';

bcn_head([
    'title' => 'Comedy Shows München: Termine der Backstage Comedy Night',
    'description' => 'Aktuelle Stand-up-Termine in München: Datum, Einlass, Beginn und Tickets ' . ($priceLabel ?: '') . ' für die nächsten Shows im Backstage.',
    'canonical' => BCN_SITE_URL . '/termine/',
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => 'Termine', 'url' => BCN_SITE_URL . '/termine/'],
        ]),
        bcn_item_list_schema($upcoming, 'Kommende Comedy Shows in München'),
    ],
]);
bcn_header('termine');
?>
  <main>
    <div class="page-hero">
      <div class="container">
        <?php bcn_breadcrumb([['name' => 'Startseite', 'href' => '/'], ['name' => 'Termine']]); ?>
        <span class="section-label">Termine</span>
        <h1>Aktuelle Comedy Shows in München</h1>
        <p>Hier stehen die kommenden Backstage Comedy Nights. Die Show findet einmal im Monat im Backstage München statt – Einlass ist jeweils eine Stunde vor Showbeginn.</p>
      </div>
    </div>
    <section class="section">
      <div class="container" style="max-width:860px;">
        <div class="event-list">
          <?php if (!$upcoming): ?>
            <p>Aktuell sind keine kommenden Termine veröffentlicht.</p>
          <?php else: foreach ($upcoming as $event) { echo bcn_render_event_card($event); } endif; ?>
        </div>
        <div class="page-cta-row">
          <a href="/tickets/" class="btn btn-primary">Alles rund um Tickets</a>
          <a href="/archiv/" class="btn btn-secondary">Vergangene Shows</a>
          <a href="/backstage-muenchen-comedy/" class="btn btn-secondary">Location</a>
        </div>
        <h2 style="margin-top:3.5rem;">So läuft ein Abend bei der Backstage Comedy Night ab</h2>
        <p>Einlass ist eine Stunde vor Showbeginn. Die Show dauert rund zwei Stunden inklusive kurzer Pause. Mehrere Stand-up-Comedians treten mit eigenem Material auf. Das Line-up wechselt und wird erst kurz vor der Show bestätigt.</p>
        <p>Die Show ist auf Deutsch und ab 18 Jahren. Tickets gibt es im Vorverkauf über Snapticket<?= $priceLabel ? ' (' . bcn_h($priceLabel) . ')' : '' ?>.</p>
      </div>
    </section>
  </main>
<?php
bcn_footer();
