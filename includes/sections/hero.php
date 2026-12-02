<?php
declare(strict_types=1);
/**
 * Section 2: Hero Section — Inspired directly by the SHEILD reference visual
 */
?>
<section id="home" class="hero" tabindex="-1" aria-labelledby="hero-heading">
  <!-- Background visual layers -->
  <div class="hero-media" aria-hidden="true">
    <img
      src="/assets/images/hero-twilight.jpg"
      alt=""
      class="hero-bg-image"
      width="1408"
      height="792"
      fetchpriority="high"
      decoding="sync"
    >
    <div class="hero-scrim"></div>
    <div class="hero-glow"></div>

    <!-- Luminous protection shield framing the right silhouette -->
    <svg class="hero-shield-visual" viewBox="0 0 360 420" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <filter id="shieldGlow" x="-30%" y="-30%" width="160%" height="160%">
          <feGaussianBlur stdDeviation="8" result="blur" />
          <feMerge>
            <feMergeNode in="blur" />
            <feMergeNode in="SourceGraphic" />
          </feMerge>
        </filter>
        <linearGradient id="shieldStroke" x1="180" y1="20" x2="180" y2="395" gradientUnits="userSpaceOnUse">
          <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.96" />
          <stop offset="65%" stop-color="#F8DCE9" stop-opacity="0.82" />
          <stop offset="100%" stop-color="#E879A5" stop-opacity="0.18" />
        </linearGradient>
      </defs>
      <path
        d="M180 28 L322 92 V204 C322 296 261 364 180 396 C99 364 38 296 38 204 V92 L180 28 Z"
        stroke="url(#shieldStroke)"
        stroke-width="10"
        stroke-linejoin="round"
        filter="url(#shieldGlow)"
      />
      <path
        d="M180 50 L300 105 V202 C300 282 248 340 180 369 C112 340 60 282 60 202 V105 L180 50 Z"
        stroke="rgba(255,255,255,0.28)"
        stroke-width="1.5"
        stroke-linejoin="round"
      />
    </svg>

    <!-- Subtle layered women profile silhouettes on bottom right -->
    <svg class="hero-silhouettes" viewBox="0 0 280 150" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M52 148 C50 120 55 104 64 95 C60 88 61 74 70 67 C79 60 92 63 97 73 C101 81 98 92 103 99 C112 108 117 123 115 148" stroke="rgba(232, 121, 165, 0.45)" stroke-width="1.6" fill="rgba(50, 22, 77, 0.45)" />
      <path d="M112 148 C110 116 116 96 127 86 C122 77 123 61 134 53 C146 44 162 48 168 60 C172 70 169 83 175 91 C186 102 191 120 189 148" stroke="rgba(248, 220, 233, 0.58)" stroke-width="1.8" fill="rgba(32, 21, 45, 0.55)" />
      <path d="M174 148 C172 110 179 86 193 74 C186 63 188 42 202 32 C216 21 236 27 244 41 C249 52 246 68 254 78 C266 91 271 114 268 148" stroke="rgba(232, 121, 165, 0.85)" stroke-width="2" fill="rgba(32, 21, 45, 0.72)" />
    </svg>
  </div>

  <!-- Foreground Hero Content -->
  <div class="container hero-container">
    <div class="hero-grid">
      <div class="hero-content">
        <p class="hero-eyebrow">
          <span>SAFE &bull; AWARE &bull; EMPOWERED</span>
          <span class="hero-eyebrow-line" aria-hidden="true"></span>
        </p>

        <h1 id="hero-heading" class="hero-title">
          Women Safety<br>
          <span class="hero-amp">&amp;</span> Awareness
        </h1>

        <p class="hero-description">
          “Because every woman deserves to feel safe, be informed and live without fear.”
        </p>

        <div class="hero-actions">
          <a class="btn btn-hero-primary" href="#know-your-rights">
            <?= lucide_icon('shield-check', 'btn-icon') ?>
            <span>Know Your Rights</span>
            <?= lucide_icon('arrow-right', 'btn-icon-trail') ?>
          </a>
          <a class="btn btn-hero-secondary" href="#safety-tips">
            <?= lucide_icon('book-open', 'btn-icon') ?>
            <span>Learn &amp; Stay Safe</span>
          </a>
        </div>
      </div>

      <div class="hero-right-accent">
        <blockquote class="hero-handwritten">
          <p>Safety<br>is a Right,<br>Not a Privilege.</p>
          <svg class="handwritten-underline" viewBox="0 0 210 18" fill="none" aria-hidden="true">
            <path d="M6 12 C56 5, 134 4, 202 9" stroke="#E879A5" stroke-width="3.5" stroke-linecap="round" />
          </svg>
        </blockquote>
      </div>
    </div>

    <!-- Bottom Feature Highlights -->
    <ul class="hero-highlights" role="list" aria-label="Key safety resources">
      <?php foreach ($heroHighlights as $highlight): ?>
        <li class="hero-highlight-item">
          <a class="hero-highlight-link" href="<?= htmlspecialchars($highlight['href'], ENT_QUOTES, 'UTF-8') ?>">
            <span class="hero-highlight-icon" aria-hidden="true">
              <?= lucide_icon($highlight['icon'], 'highlight-svg') ?>
            </span>
            <span class="hero-highlight-label"><?= htmlspecialchars($highlight['label'], ENT_QUOTES, 'UTF-8') ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- Decorative Bottom Wave -->
  <div class="hero-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,48 C280,108 580,18 900,56 C1160,86 1320,38 1440,18 L1440,120 L0,120 Z" fill="rgba(232, 121, 165, 0.24)" />
      <path d="M0,66 C320,122 660,34 980,72 C1210,98 1350,62 1440,42 L1440,120 L0,120 Z" fill="#FFF9FC" />
    </svg>
  </div>
</section>
