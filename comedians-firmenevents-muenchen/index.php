<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';

bcn_head([
    'title' => 'Comedian buchen München | Firmenevents & Comedy-Shows',
    'description' => 'Buche Comedians für Firmenfeiern in München oder plane mit uns eine eigene Stand-up-Show.',
    'canonical' => BCN_SITE_URL . '/comedians-firmenevents-muenchen/',
    'jsonld' => [
        bcn_breadcrumb_schema([
            ['name' => 'Startseite', 'url' => BCN_SITE_URL . '/'],
            ['name' => 'Comedians & Firmenevents', 'url' => BCN_SITE_URL . '/comedians-firmenevents-muenchen/'],
        ]),
        [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => 'Comedians buchen & Comedy-Shows für Unternehmen in München',
            'provider' => ['@type' => 'Organization', 'name' => BCN_ORG_NAME, 'url' => BCN_SITE_URL . '/', 'email' => BCN_EMAIL],
            'areaServed' => ['München', 'Bayern'],
            'serviceType' => ['Comedian buchen', 'Comedy Firmenevent', 'Private Comedy Show'],
            'url' => BCN_SITE_URL . '/comedians-firmenevents-muenchen/',
        ],
    ],
]);
bcn_header('firmenevents');
?>
  <main>
    <div class="page-hero b2b-hero">
      <div class="container">
        <?php bcn_breadcrumb([['name' => 'Startseite', 'href' => '/'], ['name' => 'Comedians & Firmenevents']]); ?>
        <span class="section-label">Firmenevents München</span>
        <p class="b2b-kicker">Eure Veranstaltung. Unser Humor.</p>
        <h1>Comedians buchen &amp; eigene Comedy-Shows in München veranstalten</h1>
        <p>Ihr plant eine Firmenfeier, ein Teamevent oder einen besonderen Abend mit euren Kunden? Wir vermitteln passende Comedians oder stellen gemeinsam mit euch eine eigene Stand-up-Show auf die Beine.</p>
        <div class="page-cta-row">
          <a href="#anfrage" class="btn btn-primary" data-inquiry-type="single" data-track="artist_booking_cta_click" data-cta-position="hero">Comedian anfragen</a>
          <a href="#anfrage" class="btn btn-secondary" data-inquiry-type="own_show" data-track="corporate_show_cta_click" data-cta-position="hero">Eigene Comedy-Show planen</a>
        </div>
      </div>
    </div>
    <section class="section" id="modelle">
      <div class="container">
        <h2>Zwei klar unterschiedliche Angebote</h2>
        <div class="b2b-models">
          <article class="b2b-model">
            <h3>Einen Comedian buchen</h3>
            <ul>
              <li>Einzelner Stand-up-Auftritt für eure Veranstaltung</li>
              <li>Künstlerauswahl aus unserem Netzwerk</li>
              <li>Abstimmung auf Anlass und Publikum</li>
              <li>Verfügbarkeit wird jeweils erst bestätigt</li>
            </ul>
            <a href="#anfrage" class="btn btn-primary" data-inquiry-type="single" data-track="artist_booking_cta_click" data-cta-position="model">Comedian anfragen</a>
          </article>
          <article class="b2b-model b2b-model-accent">
            <h3>Eure eigene Comedy Night</h3>
            <ul>
              <li>Gemeinsame Konzeption einer Comedy-Veranstaltung</li>
              <li>Individuelles Line-up und Showformat</li>
              <li>Organisation gemeinsam mit euch</li>
            </ul>
            <a href="#anfrage" class="btn btn-primary" data-inquiry-type="own_show" data-track="corporate_show_cta_click" data-cta-position="model">Eigene Show planen</a>
          </article>
        </div>
      </div>
    </section>
    <section class="section" id="anfrage">
      <div class="container" style="max-width:760px;">
        <h2>Anfrage stellen</h2>
        <p>Empfänger: <a href="mailto:<?= bcn_h(BCN_EMAIL) ?>"><?= bcn_h(BCN_EMAIL) ?></a>.</p>
        <form id="bcnInquiryForm" class="group-form b2b-form" action="/api/inquiry.php" method="post" novalidate>
          <div class="form-row">
            <label>Name *<input type="text" name="name" required autocomplete="name" /></label>
            <label>Firma / Organisation *<input type="text" name="company" required autocomplete="organization" /></label>
          </div>
          <div class="form-row">
            <label>E-Mail *<input type="email" name="email" required autocomplete="email" /></label>
            <label>Telefon<input type="tel" name="phone" autocomplete="tel" /></label>
          </div>
          <label>Art der Anfrage *
            <select name="inquiryType" id="inquiryType" required>
              <option value="">Bitte wählen</option>
              <option value="single">Einzelnen Comedian buchen</option>
              <option value="multiple">Mehrere Comedians buchen</option>
              <option value="own_show">Eigene Comedy-Show organisieren</option>
              <option value="moderation">Moderation anfragen</option>
              <option value="group_visit">Gruppenbesuch einer bestehenden Show</option>
              <option value="other">Sonstiges</option>
            </select>
          </label>
          <label>Nachricht *<textarea name="message" rows="5" required minlength="10"></textarea></label>
          <div aria-hidden="true" style="position:absolute;left:-9999px;height:0;overflow:hidden;">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" /></label>
          </div>
          <label class="consent-row">
            <input type="checkbox" name="consent" required />
            <span>Ich habe die <a href="/datenschutz.html">Datenschutzerklärung</a> gelesen und willige in die Verarbeitung zur Anfragenbearbeitung ein. *</span>
          </label>
          <button type="submit" class="btn btn-primary">Anfrage senden</button>
          <p id="bcnInquiryStatus" class="form-status" role="status" aria-live="polite" hidden></p>
        </form>
        <p style="margin-top:2rem;">Lieber eine bestehende Show besuchen? <a href="/gruppen-firmenevents/">Gruppen &amp; Firmenevents</a>.</p>
      </div>
    </section>
  </main>
  <script src="/assets/inquiry-form.js?v=<?= bcn_h(BCN_ASSET_VERSION) ?>" defer></script>
<?php
bcn_footer();
