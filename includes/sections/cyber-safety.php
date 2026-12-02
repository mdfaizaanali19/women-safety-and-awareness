<?php
declare(strict_types=1);
/**
 * Section 6: Cyber Safety Awareness
 */
?>
<section id="cyber-safety" class="section section-cyber" tabindex="-1" aria-labelledby="cyber-heading">
  <div class="container">
    <div class="cyber-header reveal-item">
      <div>
        <p class="section-eyebrow eyebrow-light">Cyber Safety Awareness</p>
        <h2 id="cyber-heading" class="section-title title-light">Stay Smart. Stay Safe Online.</h2>
        <p class="cyber-lead">
          Digital spaces should be safe spaces. Learn to spot online threats early, lock down your privacy, and document evidence before reporting.
        </p>
      </div>

      <div class="cyber-cta-box">
        <p class="cyber-cta-label">Official Government Reporting Portal (India)</p>
        <a
          class="btn btn-cyber-portal"
          href="https://cybercrime.gov.in/"
          target="_blank"
          rel="noopener noreferrer"
        >
          <?= lucide_icon('shield-alert', 'btn-icon') ?>
          <span>Report at cybercrime.gov.in</span>
          <?= lucide_icon('external-link', 'btn-icon-trail') ?>
        </a>
        <p class="cyber-cta-note">Ministry of Home Affairs National Cyber Crime Reporting Portal — supports anonymous reporting for women &amp; children.</p>
      </div>
    </div>

    <div class="cyber-grid">
      <?php foreach ($cyberTopics as $topic): ?>
        <article class="cyber-card reveal-item">
          <div class="cyber-card-head">
            <span class="cyber-icon" aria-hidden="true">
              <?= lucide_icon($topic['icon'], 'icon') ?>
            </span>
            <h3 class="cyber-card-title"><?= htmlspecialchars($topic['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          </div>
          <p class="cyber-card-desc"><?= htmlspecialchars($topic['description'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="cyber-tip">
            <span class="cyber-tip-label">Prevention Tip:</span>
            <span><?= htmlspecialchars($topic['tip'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
