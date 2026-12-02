<?php
declare(strict_types=1);
/**
 * Section 5: Know Your Rights (Indian Legal Protections)
 */
?>
<section id="know-your-rights" class="section section-rights" tabindex="-1" aria-labelledby="rights-heading">
  <div class="container">
    <div class="section-header-split reveal-item">
      <div>
        <p class="section-eyebrow">Know Your Rights</p>
        <h2 id="rights-heading" class="section-title">Knowledge Is Your Strongest Protection</h2>
      </div>
      <p class="section-subtitle-side">
        Understanding India’s key legal safeguards empowers women to recognise violations, preserve evidence, and seek timely institutional redressal.
      </p>
    </div>

    <div class="rights-grid">
      <?php foreach ($legalRights as $index => $right): ?>
        <article class="rights-card <?= $index === 4 ? 'rights-card-wide' : '' ?> reveal-item">
          <div class="rights-card-header">
            <span class="rights-icon-wrap" aria-hidden="true">
              <?= lucide_icon($right['icon'], 'icon-lg') ?>
            </span>
            <p class="rights-law-pill"><?= htmlspecialchars($right['law'], ENT_QUOTES, 'UTF-8') ?></p>
          </div>

          <h3 class="rights-title"><?= htmlspecialchars($right['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p class="rights-summary"><?= htmlspecialchars($right['summary'], ENT_QUOTES, 'UTF-8') ?></p>

          <div class="rights-footer">
            <button
              type="button"
              class="btn-card-link"
              data-modal-type="rights"
              data-modal-id="<?= htmlspecialchars($right['id'], ENT_QUOTES, 'UTF-8') ?>"
              aria-label="Learn more about <?= htmlspecialchars($right['title'], ENT_QUOTES, 'UTF-8') ?>"
            >
              <span>Learn More</span>
              <?= lucide_icon('arrow-right', 'icon-sm') ?>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <aside class="legal-disclaimer reveal-item" aria-label="Educational information disclaimer">
      <div class="disclaimer-icon" aria-hidden="true">
        <?= lucide_icon('info', 'icon') ?>
      </div>
      <p>
        <strong>Educational Information Notice:</strong> The legal summaries on SHEILD are provided strictly for general awareness and educational reference under Indian law (including the Protection of Women from Domestic Violence Act, 2005, the Sexual Harassment of Women at Workplace Act, 2013, and the Bharatiya Nyaya Sanhita, 2023). They do not constitute formal legal advice. For guidance on an active matter, please consult a qualified advocate or contact your District Legal Services Authority (NALSA Helpline: <strong>15100</strong>).
      </p>
    </aside>
  </div>
</section>
