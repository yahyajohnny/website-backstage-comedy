<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';
bcn_head([
    'title' => 'Datenschutzerklärung | Backstage Comedy Night München',
    'description' => 'Datenschutzerklärung der Backstage Comedy Night München gemäß DSGVO.',
    'canonical' => BCN_SITE_URL . '/datenschutz.html',
    'robots' => 'noindex, follow',
]);
bcn_header('');
?>
  <main>
    <div class="page-hero"><div class="container"><span class="section-label">Rechtliches</span><h1>Datenschutzerklärung</h1></div></div>
    <div class="container"><div class="prose">
      <h2>1. Verantwortlicher</h2>
      <p>Yahya Pervaiz<br />Drosselstr. 2<br />85405 Nandlstadt<br />E-Mail: <a href="mailto:<?= bcn_h(BCN_EMAIL) ?>"><?= bcn_h(BCN_EMAIL) ?></a></p>
      <h2>2. Hosting</h2>
      <p>Diese Website wird gehostet von ALL-INKL.COM – Neue Medien Münnich, Hauptstraße 68, 02742 Friedersdorf. Beim Aufruf werden Server-Log-Dateien erhoben. Rechtsgrundlage: Art. 6 Abs. 1 lit. f DSGVO.</p>
      <h2>3. Cookies und Einwilligung</h2>
      <p>Technisch notwendige Speicherung (z. B. Einwilligungsstatus im localStorage) ist immer aktiv. Statistik (Matomo) und Google Ads werden erst nach Zustimmung im Cookie-Banner geladen. Die Einwilligung kann über „Nur notwendige“ widerrufen werden.</p>
      <h2>4. Google Fonts</h2>
      <p>Schriften werden von Google Fonts geladen. Dabei kann die IP-Adresse an Google übertragen werden. Anbieter: Google Ireland Limited / Google LLC.</p>
      <h2>5. Google Maps</h2>
      <p>Eine Karte wird nur nach Klick geladen. Dann kann eine Verbindung zu Google hergestellt werden.</p>
      <h2>6. Ticketverkauf über Snapticket</h2>
      <p>Der Ticketverkauf erfolgt über Snapticket (shop.snapticket.de). Beim Klick auf einen Ticket-Link verlassen Sie diese Website. Käufe finden auf Snapticket statt. Diese Website misst Ticketkäufe nicht selbst, weil keine verifizierte Kauf-Schnittstelle von Snapticket angebunden ist. Klicks auf Ticket-Links werden nach Einwilligung als eigenes Ereignis <code>ticket_click</code> erfasst, nicht als Kauf.</p>
      <h2>7. Kontakt- und Anfrageformulare</h2>
      <p>Angaben aus Gruppen- oder Firmenevent-Anfragen werden zur Bearbeitung gespeichert. Rechtsgrundlage: Art. 6 Abs. 1 lit. b bzw. lit. a DSGVO.</p>
      <h2>8. Matomo</h2>
      <p>Nach Einwilligung wird Matomo auf <code>matomo.yahyapervaiz.com</code> geladen. Rechtsgrundlage: Art. 6 Abs. 1 lit. a DSGVO.</p>
      <h2>9. Google Ads</h2>
      <p>Das Google-Tag <code>AW-18538304027</code> wird mit Consent Mode geladen. Cookies bleiben bis zur Einwilligung deaktiviert. Nach Einwilligung können Anzeigenmessung und Ticket-Klick-Ereignisse übermittelt werden. Ein Kaufereignis wird auf dieser Website nicht ausgelöst.</p>
      <h2>10. Ihre Rechte</h2>
      <p>Sie haben Rechte auf Auskunft, Berichtigung, Löschung, Einschränkung, Widerspruch und Datenübertragbarkeit sowie ein Beschwerderecht bei einer Aufsichtsbehörde. Kontakt: <a href="mailto:<?= bcn_h(BCN_EMAIL) ?>"><?= bcn_h(BCN_EMAIL) ?></a></p>
      <p>Stand: Dezember 2026.</p>
    </div></div>
  </main>
<?php
bcn_footer();
