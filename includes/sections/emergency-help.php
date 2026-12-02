<?php
declare(strict_types=1);
/**
 * Section 7: Emergency Help
 */
?>
<section id="emergency-help" class="section section-emergency" tabindex="-1" aria-labelledby="emergency-heading">
  <div class="container">
    <div class="emergency-banner reveal-item">
      <div class="emergency-intro">
        <p class="section-eyebrow eyebrow-urgent">Emergency Assistance</p>
        <h2 id="emergency-heading" class="section-title">Help Is Always Within Reach</h2>
        <p class="section-lead">
          If you or someone near you faces immediate danger, harassment, or cyber financial extortion, contact official national emergency helplines directly.
        </p>
      </div>

      <div class="emergency-primary-cta">
        <a class="btn btn-emergency-main" href="tel:112">
          <?= lucide_icon('phone-call', 'btn-icon') ?>
          <span>Emergency Call 112</span>
        </a>
        <span class="emergency-cta-caption">Direct mobile/landline dialler</span>
      </div>
    </div>

    <div class="emergency-grid">
      <?php foreach ($emergencyHelplines as $helpline): ?>
        <article class="emergency-card <?= $helpline['featured'] ? 'emergency-card-featured' : '' ?> reveal-item">
          <div class="emergency-card-top">
            <span class="emergency-badge"><?= htmlspecialchars($helpline['badge'], ENT_QUOTES, 'UTF-8') ?></span>
            <span class="emergency-icon-circle" aria-hidden="true">
              <?= lucide_icon('phone-call', 'icon') ?>
            </span>
          </div>

          <p class="emergency-number"><?= htmlspecialchars($helpline['number'], ENT_QUOTES, 'UTF-8') ?></p>
          <h3 class="emergency-card-title"><?= htmlspecialchars($helpline['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p class="emergency-card-desc"><?= htmlspecialchars($helpline['description'], ENT_QUOTES, 'UTF-8') ?></p>

          <a
            class="btn <?= $helpline['featured'] ? 'btn-call-featured' : 'btn-call-standard' ?>"
            href="tel:<?= htmlspecialchars($helpline['number'], ENT_QUOTES, 'UTF-8') ?>"
          >
            <?= lucide_icon('phone', 'btn-icon') ?>
            <span>Call <?= htmlspecialchars($helpline['number'], ENT_QUOTES, 'UTF-8') ?> Now</span>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

    <aside class="emergency-disclaimer reveal-item" aria-label="Emergency service coverage notice">
      <div class="disclaimer-icon" aria-hidden="true">
        <?= lucide_icon('alert-triangle', 'icon') ?>
      </div>
      <p>
        <strong>Important Notice:</strong> Helpline availability, response times, and regional routing may vary by state, district, and telecom coverage across India. <strong>SHEILD is an educational safety &amp; awareness platform and is not an emergency dispatch or response service.</strong> In life-threatening emergencies, always dial <strong>112</strong> or contact your nearest police station directly.
      </p>
    </aside>
  </div>
</section>
