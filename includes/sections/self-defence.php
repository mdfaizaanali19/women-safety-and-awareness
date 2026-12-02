<?php
declare(strict_types=1);
/**
 * Section 8: Self-Defence Awareness
 */
?>
<section id="self-defence" class="section section-self-defence" tabindex="-1" aria-labelledby="self-defence-heading">
  <div class="container">
    <div class="defence-grid">
      <div class="defence-content reveal-item">
        <p class="section-eyebrow">Self-Defence Awareness</p>
        <h2 id="self-defence-heading" class="section-title">Confidence Begins With Awareness</h2>
        <p class="section-lead">
          Effective personal protection starts long before physical contact—through calm observation, assertive boundaries, and informed training with qualified instructors.
        </p>

        <ol class="defence-pillars" role="list">
          <?php foreach ($selfDefencePillars as $index => $pillar): ?>
            <li class="defence-pillar">
              <div class="pillar-icon-wrap" aria-hidden="true">
                <?= lucide_icon($pillar['icon'], 'icon') ?>
              </div>
              <div class="pillar-body">
                <h3 class="pillar-title"><?= htmlspecialchars($pillar['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="pillar-desc"><?= htmlspecialchars($pillar['description'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>

        <p class="defence-safety-note">
          <?= lucide_icon('info', 'inline-icon') ?>
          <span>
            <strong>Training Note:</strong> Physical self-defence techniques should only be practised under certified, reputable instructors in a safe environment—never rely on unverified online stunts.
          </span>
        </p>
      </div>

      <div class="defence-media reveal-item">
        <div class="editorial-frame editorial-frame-dark">
          <img
            src="/assets/images/self-defence.jpg"
            alt="Illustration of a calm, confident woman standing in an alert posture surrounded by protective purple and rose-pink concentric ripples"
            class="editorial-img"
            width="1024"
            height="768"
            loading="lazy"
            decoding="async"
          >
          <div class="defence-caption-card">
            <span class="defence-caption-kicker">Preparedness Mindset</span>
            <p class="defence-caption-text">Awareness + Voice + Safe Exit = Your strongest first line of defence.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
