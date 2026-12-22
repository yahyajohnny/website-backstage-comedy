<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';
$gallery = bcn_gallery_items();

bcn_head([
    'title' => 'Galerie – Stand-up Comedy Fotos aus München | Backstage Comedy Night',
    'description' => 'Fotos und Impressionen von der Backstage Comedy Night im Backstage München.',
    'canonical' => BCN_SITE_URL . '/galerie.html',
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => 'Galerie', 'url' => BCN_SITE_URL . '/galerie.html'],
        ]),
        [
            '@context' => 'https://schema.org',
            '@type' => 'ImageGallery',
            'name' => 'Backstage Comedy Night München – Galerie',
            'url' => BCN_SITE_URL . '/galerie.html',
        ],
    ],
]);
bcn_header('galerie');
?>
  <main>
    <div class="page-hero">
      <div class="container">
        <?php bcn_breadcrumb([['name' => 'Startseite', 'href' => '/'], ['name' => 'Galerie']]); ?>
        <span class="section-label">Impressionen</span>
        <h1>Galerie – Stand-up Comedy in München</h1>
        <p>Fotos und Impressionen von der Backstage Comedy Night im Backstage München.</p>
      </div>
    </div>
    <section class="section">
      <div class="container">
        <div class="gallery-page-grid" id="galleryGrid" data-ssr="1" aria-label="Galerie aller Show-Fotos">
          <?php foreach ($gallery as $i => $item): ?>
          <figure class="gallery-page-item" data-index="<?= (int) $i ?>">
            <img src="/assets/galerie/webp/<?= bcn_h($item['webp']) ?>" alt="<?= bcn_h($item['alt']) ?>" loading="lazy" width="800" height="600" />
            <figcaption><?= bcn_h($item['caption']) ?></figcaption>
          </figure>
          <?php endforeach; ?>
        </div>
        <div style="max-width:760px;margin:3rem auto 0;">
          <h2>So sieht ein Abend bei der Backstage Comedy Night aus</h2>
          <p>Die Fotos entstehen live bei unseren Shows im Backstage München. Die Bühne ist nah am Publikum. Eine Zuordnung der Fotos zu einem konkreten Showdatum ist derzeit nicht belegt.</p>
          <p>Nächste Shows: <a href="/termine/">Termine</a>, Tickets: <a href="/tickets/">Ticket-Seite</a>.</p>
        </div>
      </div>
    </section>
  </main>
  <div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Foto-Lightbox">
    <button id="lightboxClose" class="lightbox-close" aria-label="Lightbox schließen">×</button>
    <button id="lightboxPrev" class="lightbox-prev" aria-label="Vorheriges Foto">‹</button>
    <div class="lightbox-img-wrap"><img id="lightboxImg" src="" alt="" /></div>
    <button id="lightboxNext" class="lightbox-next" aria-label="Nächstes Foto">›</button>
  </div>
  <script src="/galerie.js?v=<?= bcn_h(BCN_ASSET_VERSION) ?>" defer></script>
<?php
bcn_footer();
