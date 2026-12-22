<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';

$past = bcn_past_events();
$gallery = bcn_gallery_items();

bcn_head([
    'title' => 'Archiv: Vergangene Comedy Shows in München | Backstage Comedy Night',
    'description' => 'Archiv der vergangenen Backstage Comedy Nights im Backstage München mit Datum, Showinfos und Fotos. Kommende Termine stehen unter /termine/.',
    'canonical' => BCN_SITE_URL . '/archiv/',
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => 'Archiv', 'url' => BCN_SITE_URL . '/archiv/'],
        ]),
        bcn_item_list_schema($past, 'Vergangene Comedy Shows in München'),
    ],
]);
bcn_header('archiv');
?>
  <main>
    <div class="page-hero">
      <div class="container">
        <?php bcn_breadcrumb([['name' => 'Startseite', 'href' => '/'], ['name' => 'Archiv']]); ?>
        <span class="section-label">Archiv</span>
        <h1>Vergangene Comedy Shows in München</h1>
        <p>Hier stehen nur Shows, deren Termin über Snapticket belegt ist. Kommende Abende findest du in der <a href="/termine/">Terminübersicht</a>.</p>
      </div>
    </div>
    <section class="section">
      <div class="container" style="max-width:860px;">
        <div class="event-list">
          <?php foreach ($past as $event) { echo bcn_render_event_card($event); } ?>
        </div>
        <h2 style="margin-top:3rem;">Fotos aus vergangenen Shows</h2>
        <p>Die Galerie zeigt Impressionen aus der Reihe. Eine Zuordnung einzelner Fotos zu einem konkreten Abend ist derzeit nicht belegt.</p>
        <div class="archive-gallery">
          <?php foreach ($gallery as $item): ?>
          <figure>
            <img src="/assets/galerie/webp/<?= bcn_h($item['webp']) ?>" alt="<?= bcn_h($item['alt']) ?>" loading="lazy" width="800" height="600" />
            <figcaption><?= bcn_h($item['caption']) ?></figcaption>
          </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>
<?php
bcn_footer();
