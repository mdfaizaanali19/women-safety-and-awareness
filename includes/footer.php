<?php
declare(strict_types=1);
/**
 * Site Footer
 */
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="site-logo footer-logo" href="#home" aria-label="SHEILD — Back to top">
          <span class="logo-mark" aria-hidden="true">
            <?= lucide_icon('shield-check', 'logo-icon') ?>
          </span>
          <span class="logo-text">
            <span class="logo-wordmark">SHEILD</span>
            <span class="logo-sub">Safe · Aware · Empowered</span>
          </span>
        </a>
        <p class="footer-mission">
          <strong>Safety, Help, Empowerment, Information, Learning and Dignity.</strong>
          An educational platform dedicated to equipping women with practical safety knowledge, legal awareness, and verified support pathways.
        </p>
        <p class="footer-closing-quote">
          “Every Woman Deserves Safety, Respect and Freedom.”
        </p>
      </div>

      <div class="footer-col">
        <h2 class="footer-heading">Quick Navigation</h2>
        <ul class="footer-list" role="list">
          <?php foreach ($navItems as $item): ?>
            <li>
              <a href="#<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="footer-col">
        <h2 class="footer-heading">Safety Resources</h2>
        <ul class="footer-list" role="list">
          <li><a href="#safety-tips">Personal Safety Checklists</a></li>
          <li><a href="#know-your-rights">Indian Legal Protections</a></li>
          <li><a href="#cyber-safety">Cyber Safety Guide</a></li>
          <li><a href="#self-defence">Self-Defence Awareness</a></li>
          <li><a href="#contact">Awareness &amp; Feedback Form</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h2 class="footer-heading">Official Emergency Resources</h2>
        <ul class="footer-list footer-emergency-list" role="list">
          <li>
            <a href="tel:112">
              <?= lucide_icon('phone', 'footer-icon') ?>
              <span><strong>112</strong> — Emergency Response (ERSS)</span>
            </a>
          </li>
          <li>
            <a href="tel:181">
              <?= lucide_icon('phone', 'footer-icon') ?>
              <span><strong>181</strong> — Women Helpline</span>
            </a>
          </li>
          <li>
            <a href="tel:1930">
              <?= lucide_icon('phone', 'footer-icon') ?>
              <span><strong>1930</strong> — Cyber Financial Fraud</span>
            </a>
          </li>
          <li>
            <a href="https://cybercrime.gov.in/" target="_blank" rel="noopener noreferrer">
              <?= lucide_icon('external-link', 'footer-icon') ?>
              <span>National Cyber Crime Portal</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p class="footer-copyright">
        &copy; <?= htmlspecialchars($siteConfig['year'], ENT_QUOTES, 'UTF-8') ?> SHEILD — Women Safety &amp; Awareness Platform. Educational awareness resource.
      </p>
      <p class="footer-note">
        Availability of regional helplines may vary by location. In an emergency, dial <strong>112</strong>.
      </p>
    </div>
  </div>
</footer>
