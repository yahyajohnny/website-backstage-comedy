<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';

$slug = isset($_GET['slug']) ? (string) $_GET['slug'] : '';
if ($slug === '' && isset($_SERVER['REQUEST_URI'])) {
    if (preg_match('#/termine/([a-z0-9-]+)/?#', (string) $_SERVER['REQUEST_URI'], $m)) {
        $slug = $m[1];
    }
}

$event = $slug !== '' ? bcn_event_by_slug($slug) : null;
if (!$event) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}

$image = bcn_show_image();
$short = bcn_format_short_date($event['startAt']);
$isPast = !empty($event['isPast']);
$title = $isPast
    ? $event['name'] . ' | Archiv München'
    : $event['name'] . ' | München';
$description = $isPast
    ? 'Archiv: Backstage Comedy Night am ' . $short . ' im Backstage München. Showinfos und Fotos vergangener Abende.'
    : 'Live-Stand-up im Backstage München am ' . $short . '. Einlass ' . bcn_format_time($event['doorsAt']) . ' Uhr, Beginn ' . bcn_format_time($event['startAt']) . ' Uhr, Tickets ' . bcn_price_label((float) $event['minPrice']) . '.';

bcn_head([
    'title' => $title,
    'description' => $description,
    'canonical' => $event['url'],
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => $isPast ? 'Archiv' : 'Termine', 'url' => BCN_SITE_URL . ($isPast ? '/archiv/' : '/termine/')],
            ['name' => $short, 'url' => $event['url']],
        ]),
        bcn_event_schema($event),
    ],
]);
bcn_header($isPast ? 'archiv' : 'termine');
?>
  <main>
    <div class="page-hero">
      <div class="container">
        <?php bcn_breadcrumb([
            ['name' => 'Startseite', 'href' => '/'],
            ['name' => $isPast ? 'Archiv' : 'Termine', 'href' => $isPast ? '/archiv/' : '/termine/'],
            ['name' => $short],
        ]); ?>
        <span class="section-label"><?= $isPast ? 'Vergangene Show' : 'Comedy Show München' ?></span>
        <h1>Backstage Comedy Night – <?= bcn_h($short) ?></h1>
        <p><?= bcn_h(bcn_format_weekday_date($event['startAt'])) ?> · Backstage München</p>
        <?php if (!$isPast): ?>
          <p class="hero-next-show"><strong><?= bcn_h(bcn_price_label((float) $event['minPrice'])) ?></strong> · <?= bcn_h(bcn_status_label($event)) ?></p>
          <?= bcn_ticket_button($event, 'Tickets für den ' . $short . ' sichern') ?>
        <?php else: ?>
          <p>Diese Show hat stattgefunden. Tickets sind nicht mehr im Verkauf.</p>
        <?php endif; ?>
      </div>
    </div>

    <section class="section">
      <div class="container" style="max-width:860px;">
        <figure class="event-poster">
          <img src="<?= bcn_h($image['src']) ?>" alt="<?= bcn_h($image['alt'] . ' am ' . $short) ?>" width="1280" height="476" />
          <figcaption><?= bcn_h($image['alt']) ?></figcaption>
        </figure>

        <div class="event-detail-box">
          <h2>Showinfos</h2>
          <dl class="event-facts">
            <div><dt>Datum</dt><dd><?= bcn_h(bcn_format_weekday_date($event['startAt'])) ?></dd></div>
            <div><dt>Einlass</dt><dd><?= bcn_h(bcn_format_time($event['doorsAt'])) ?> Uhr</dd></div>
            <div><dt>Showbeginn</dt><dd><?= bcn_h(bcn_format_time($event['startAt'])) ?> Uhr</dd></div>
            <div><dt>Ende</dt><dd>ca. <?= bcn_h(bcn_format_time($event['endAt'])) ?> Uhr</dd></div>
            <div><dt>Location</dt><dd>Backstage München, Reitknechtstr. 6, 80639 München</dd></div>
            <div><dt>Tickets</dt><dd><?= $isPast ? 'Verkauf beendet' : bcn_h(bcn_price_label((float) $event['minPrice'])) . ' im Vorverkauf' ?></dd></div>
            <div><dt>Status</dt><dd><?= bcn_h(bcn_status_label($event)) ?></dd></div>
            <div><dt>Sprache</dt><dd>Deutsch</dd></div>
            <div><dt>Mindestalter</dt><dd>18 Jahre (Ausweis mitbringen)</dd></div>
          </dl>
          <?php if (!$isPast) { echo bcn_ticket_button($event, 'Tickets für den ' . $short . ' sichern'); } ?>
        </div>

        <h2 style="margin-top:3rem;">Über diesen Abend</h2>
        <p><?= bcn_h(bcn_event_intro($event)) ?></p>
        <p><?= bcn_h($event['summary']) ?></p>

        <h2>Das Line-up</h2>
        <?php if (!empty($event['lineupConfirmed']) && !empty($event['lineup'])): ?>
          <ul>
            <?php foreach ($event['lineup'] as $artist): ?>
              <li><?= bcn_h($artist['name']) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>Das Line-up wird kurz vor der Show bekannt gegeben. Bestätigte Namen liegen für diesen Termin noch nicht vor.</p>
        <?php endif; ?>

        <h2>Veranstalter</h2>
        <p>Die Backstage Comedy Night wird von Yahya Pervaiz und Bilal Mohammed organisiert. Das sind die bestätigten Gesichter hinter der Reihe. Ob sie an diesem Abend selbst auftreten, ist ohne bestätigtes Line-up nicht angegeben.</p>
        <ul>
          <?php foreach (bcn_organizers() as $person): ?>
            <li><a href="<?= bcn_h($person['instagram']) ?>" target="_blank" rel="noopener noreferrer"><?= bcn_h($person['name']) ?></a> – <?= bcn_h($person['role']) ?></li>
          <?php endforeach; ?>
        </ul>

        <h2>Das erwartet dich</h2>
        <p>Stand-up Comedy live im Backstage: eine kuratierte Mixed Show, kein Open Mic. Mehrere Sets hintereinander, Clubatmosphäre, Bar im Saal. Die Show dauert rund zwei Stunden inklusive kurzer Pause und ist auf Deutsch.</p>

        <?php if ($isPast): ?>
        <h2>Rückblick</h2>
        <p>Für diesen Abend liegt noch kein redaktioneller Recap vor. Fotos aus den Shows findest du in der <a href="/galerie.html">Galerie</a> und im <a href="/archiv/">Archiv</a>.</p>
        <?php endif; ?>

        <h2>Location und Anfahrt</h2>
        <p>Backstage München, Reitknechtstr. 6, 80639 München. S-Bahn Hirschgarten, ca. 5 Minuten zu Fuß. Mehr: <a href="/backstage-muenchen-comedy/">Comedy im Backstage München</a>.</p>
        <p><a href="https://maps.google.com/?q=Reitknechtstr.+6,+80639+M%C3%BCnchen" target="_blank" rel="noopener noreferrer">Route in Google Maps öffnen →</a></p>

        <div class="page-cta-row">
          <?php if (!$isPast) { echo bcn_ticket_button($event, 'Tickets sichern'); } ?>
          <a href="<?= $isPast ? '/archiv/' : '/termine/' ?>" class="btn btn-secondary"><?= $isPast ? 'Alle vergangenen Shows' : 'Alle Termine ansehen' ?></a>
          <a href="/" class="btn btn-secondary">Stand-up Comedy München</a>
        </div>
      </div>
    </section>
  </main>
<?php
bcn_footer();
