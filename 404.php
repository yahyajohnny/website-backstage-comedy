<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';
http_response_code(404);
bcn_head([
    'title' => 'Seite nicht gefunden (404) | Backstage Comedy Night München',
    'description' => 'Diese Seite gibt es nicht. Zurück zur Startseite, zu Terminen oder Tickets.',
    'canonical' => BCN_SITE_URL . '/404.php',
    'robots' => 'noindex, follow',
]);
bcn_header('');
?>
  <main class="error-page">
    <div class="container">
      <p class="section-label">Fehler 404</p>
      <p class="error-code" aria-hidden="true">404</p>
      <h1>Diese Seite ist nicht (mehr) auf der Bühne.</h1>
      <p>Der Link ist kaputt, veraltet oder falsch getippt.</p>
      <div class="page-cta-row">
        <a href="/" class="btn btn-primary">Zur Startseite</a>
        <a href="/termine/" class="btn btn-secondary">Comedy Shows &amp; Termine</a>
        <a href="/tickets/" class="btn btn-secondary">Tickets</a>
        <a href="/archiv/" class="btn btn-secondary">Archiv</a>
      </div>
    </div>
  </main>
<?php
bcn_footer();
