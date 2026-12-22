<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';
$next = bcn_next_event();

bcn_head([
    'title' => 'Gruppen & Teamabend: Backstage Comedy Night München',
    'description' => 'Mit der Gruppe oder dem Team eine bestehende Backstage Comedy Night in München besuchen – Geburtstag, JGA oder Teamabend.',
    'canonical' => BCN_SITE_URL . '/gruppen-firmenevents/',
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => 'Gruppen & Firmenevents', 'url' => BCN_SITE_URL . '/gruppen-firmenevents/'],
        ]),
    ],
]);
bcn_header('gruppen');
?>
  <main>
    <div class="page-hero">
      <div class="container">
        <?php bcn_breadcrumb([['name' => 'Startseite', 'href' => '/'], ['name' => 'Gruppen & Firmenevents']]); ?>
        <span class="section-label">Gruppenbesuche</span>
        <h1>Mit der Gruppe zur Backstage Comedy Night</h1>
        <p>Ihr wollt gemeinsam eine bestehende Show besuchen – Geburtstag, JGA, Teamabend oder Firmenausflug.</p>
      </div>
    </div>
    <section class="section">
      <div class="container" style="max-width:860px;">
        <div class="b2b-crosslink">
          <p><strong>Du möchtest nicht nur Tickets für eine bestehende Show, sondern einen Comedian oder eine eigene Comedy-Veranstaltung buchen?</strong></p>
          <p><a class="btn btn-primary" href="/comedians-firmenevents-muenchen/">Zur Künstler- &amp; Firmenevent-Seite</a></p>
        </div>
        <h2>Für wen der Abend passt</h2>
        <p><strong>Geburtstage:</strong> ein gemeinsamer Comedy-Abend statt Restaurant für zwölf Leute.</p>
        <p><strong>JGA:</strong> Programmpunkt, der auch wirklich allen Spaß macht.</p>
        <p><strong>Team- und Firmenausflüge:</strong> gemeinsam eine reguläre Backstage Comedy Night erleben.</p>
        <h2>So läuft es ab</h2>
        <p>Für kleinere Gruppen reicht der <a href="/tickets/">Vorverkauf</a>. Für größere Gruppen schreibt uns über das Formular unten.</p>
        <h2>Der nächste Termin</h2>
        <div class="event-list"><?php if ($next) { echo bcn_render_event_card($next); } ?></div>
        <h2 style="margin-top:3rem;">Gruppenanfrage</h2>
        <form id="bcnInquiryForm" class="group-form" action="/api/inquiry.php" method="post" novalidate>
          <input type="hidden" name="inquiryType" id="inquiryType" value="group_visit" />
          <div class="form-row">
            <label>Name *<input type="text" name="name" required autocomplete="name" /></label>
            <label>Firma / Organisation *<input type="text" name="company" required placeholder="Firma, Verein oder privat" /></label>
          </div>
          <div class="form-row">
            <label>E-Mail *<input type="email" name="email" required autocomplete="email" /></label>
            <label>Telefon<input type="tel" name="phone" /></label>
          </div>
          <div class="form-row">
            <label>Wunschtermin<input type="text" name="eventDate" placeholder="nächste Show oder Datum" /></label>
            <label>Gruppengröße<input type="text" name="guests" placeholder="z. B. 15" /></label>
          </div>
          <label>Anlass<input type="text" name="occasion" placeholder="Geburtstag, JGA, Teamabend …" /></label>
          <label>Nachricht *<textarea name="message" rows="4" required minlength="10"></textarea></label>
          <div style="position:absolute;left:-9999px;height:0;overflow:hidden;" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" /></label>
          </div>
          <label class="consent-row">
            <input type="checkbox" name="consent" required />
            <span>Ich habe die <a href="/datenschutz.html">Datenschutzerklärung</a> gelesen und willige in die Verarbeitung zur Anfragenbearbeitung ein. *</span>
          </label>
          <button type="submit" class="btn btn-primary">Gruppenanfrage senden</button>
          <p id="bcnInquiryStatus" class="form-status" role="status" aria-live="polite" hidden></p>
          <p class="form-note">Oder direkt: <a href="mailto:<?= bcn_h(BCN_EMAIL) ?>"><?= bcn_h(BCN_EMAIL) ?></a></p>
        </form>
      </div>
    </section>
  </main>
  <script src="/assets/inquiry-form.js?v=<?= bcn_h(BCN_ASSET_VERSION) ?>" defer></script>
<?php
bcn_footer();
