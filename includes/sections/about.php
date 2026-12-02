<?php
declare(strict_types=1);
/**
 * Section 3: About SHEILD
 */
?>
<section id="about" class="section section-about" tabindex="-1" aria-labelledby="about-heading">
  <div class="container">
    <div class="about-grid">
      <div class="about-media reveal-item">
        <div class="editorial-frame">
          <img
            src="/assets/images/about-empowerment.jpg"
            alt="Three women standing together in mutual mentorship, conversation, and solidarity"
            class="editorial-img"
            width="1024"
            height="768"
            loading="lazy"
            decoding="async"
          >
          <div class="acronym-pill">
            <span class="acronym-badge">S · H · E · I · L · D</span>
            <span class="acronym-caption">Safety · Help · Empowerment · Information · Learning · Dignity</span>
          </div>
        </div>
      </div>

      <div class="about-content reveal-item">
        <p class="section-eyebrow">About SHEILD</p>
        <h2 id="about-heading" class="section-title">Empowering Women Through Awareness</h2>
        <p class="section-lead">
          SHEILD is dedicated to creating awareness, providing useful safety information and helping women understand their rights and available support systems.
        </p>

        <ul class="values-list" role="list">
          <?php foreach ($aboutValues as $value): ?>
            <li class="value-card">
              <div class="value-icon-wrap" aria-hidden="true">
                <?= lucide_icon($value['icon'], 'icon') ?>
              </div>
              <div class="value-body">
                <h3 class="value-title"><?= htmlspecialchars($value['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="value-desc"><?= htmlspecialchars($value['description'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
