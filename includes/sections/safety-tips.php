<?php
declare(strict_types=1);
/**
 * Section 4: Personal Safety Tips
 */
?>
<section id="safety-tips" class="section section-safety" tabindex="-1" aria-labelledby="safety-heading">
  <div class="container">
    <div class="section-header-center reveal-item">
      <p class="section-eyebrow">Personal Safety Tips</p>
      <h2 id="safety-heading" class="section-title">Your Safety Matters. Every Day.</h2>
      <p class="section-subtitle">
        Practical, everyday habits across public spaces, workplaces, transit, and personal boundaries. Select any card to explore an actionable checklist.
      </p>
    </div>

    <div class="cards-grid cards-grid-4">
      <?php foreach ($safetyTips as $tip): ?>
        <article class="safety-card reveal-item">
          <div class="safety-card-top">
            <span class="card-icon-badge" aria-hidden="true">
              <?= lucide_icon($tip['icon'], 'icon-lg') ?>
            </span>
            <span class="card-tag"><?= htmlspecialchars($tip['badge'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <h3 class="card-title"><?= htmlspecialchars($tip['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p class="card-summary"><?= htmlspecialchars($tip['summary'], ENT_QUOTES, 'UTF-8') ?></p>

          <ul class="card-bullets" role="list">
            <?php foreach ($tip['points'] as $point): ?>
              <li>
                <?= lucide_icon('check-circle', 'bullet-icon') ?>
                <span><?= htmlspecialchars($point, ENT_QUOTES, 'UTF-8') ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <div class="card-footer">
            <button
              type="button"
              class="btn-card-link"
              data-modal-type="safety"
              data-modal-id="<?= htmlspecialchars($tip['id'], ENT_QUOTES, 'UTF-8') ?>"
              aria-label="Learn more about <?= htmlspecialchars($tip['title'], ENT_QUOTES, 'UTF-8') ?>"
            >
              <span>Learn More</span>
              <?= lucide_icon('arrow-right', 'icon-sm') ?>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
