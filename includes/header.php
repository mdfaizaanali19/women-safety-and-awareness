<?php
declare(strict_types=1);
/**
 * Sticky Site Header & Responsive Single-Tree Navigation
 */
?>
<header class="site-header" id="site-header">
  <a class="skip-link visually-hidden" href="#main-content">Skip to main content</a>
  <div class="container header-inner">
    <a class="site-logo" href="#home" aria-label="SHEILD — Home">
      <span class="logo-mark" aria-hidden="true">
        <?= lucide_icon('shield-check', 'logo-icon') ?>
      </span>
      <span class="logo-text">
        <span class="logo-wordmark">SHEILD</span>
        <span class="logo-sub">Safe · Aware · Empowered</span>
      </span>
    </a>

    <nav class="site-nav" aria-label="Primary">
      <button
        class="menu-button"
        type="button"
        popovertarget="site-menu"
        popovertargetaction="toggle"
        aria-controls="site-menu"
        aria-label="Open navigation menu"
      >
        <?= lucide_icon('menu', 'icon-menu') ?>
        <span class="menu-button-label">Menu</span>
      </button>

      <div id="site-menu" class="site-menu" popover="auto">
        <div class="mobile-menu-header">
          <span class="mobile-menu-title">Navigate SHEILD</span>
          <button
            class="mobile-menu-close"
            type="button"
            popovertarget="site-menu"
            popovertargetaction="hide"
            aria-label="Close navigation menu"
          >
            <?= lucide_icon('x', 'icon') ?>
          </button>
        </div>

        <ul class="nav-links" role="list">
          <?php foreach ($navItems as $index => $item): ?>
            <li>
              <a
                class="nav-link"
                href="#<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>"
                <?= $index === 0 ? 'aria-current="true"' : '' ?>
              >
                <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>

        <a class="btn btn-help nav-cta" href="#emergency-help">
          <?= lucide_icon('phone-call', 'btn-icon') ?>
          <span>Get Help</span>
        </a>
      </div>
    </nav>
  </div>
</header>
