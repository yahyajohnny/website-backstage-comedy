<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';
bcn_head([
    'title' => 'Impressum | Backstage Comedy Night München',
    'description' => 'Impressum der Backstage Comedy Night München – Angaben gemäß § 5 TMG.',
    'canonical' => BCN_SITE_URL . '/impressum.html',
    'robots' => 'noindex, follow',
]);
bcn_header('');
?>
  <main>
    <div class="page-hero"><div class="container"><span class="section-label">Rechtliches</span><h1>Impressum</h1></div></div>
    <div class="container"><div class="prose">
      <p>Angaben gemäß § 5 TMG</p>
      <h2>Verantwortlicher</h2>
      <p>Yahya Pervaiz<br />Drosselstr. 2<br />85405 Nandlstadt</p>
      <h2>Kontakt</h2>
      <p>E-Mail: <a href="mailto:<?= bcn_h(BCN_EMAIL) ?>"><?= bcn_h(BCN_EMAIL) ?></a></p>
      <h2>Verantwortlich für den Inhalt nach § 55 Abs. 2 RStV</h2>
      <p>Yahya Pervaiz<br />Drosselstr. 2<br />85405 Nandlstadt</p>
      <h2>Haftung für Inhalte</h2>
      <p>Als Diensteanbieter sind wir gemäß § 7 Abs. 1 TMG für eigene Inhalte auf diesen Seiten nach den allgemeinen Gesetzen verantwortlich.</p>
      <h2>Haftung für Links</h2>
      <p>Unser Angebot enthält Links zu externen Websites Dritter, auf deren Inhalte wir keinen Einfluss haben.</p>
    </div></div>
  </main>
<?php
bcn_footer();
