<?php
declare(strict_types=1);

session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

require_once __DIR__ . '/data/content.php';
require_once __DIR__ . '/includes/icons.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($siteConfig['description'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#32164D">
  <title><?= htmlspecialchars($siteConfig['title'], ENT_QUOTES, 'UTF-8') ?></title>

  <!-- Google Fonts: Poppins (headings), Inter (body), Caveat (handwritten hero accent) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap"
    rel="stylesheet"
  >

  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php require __DIR__ . '/includes/header.php'; ?>

  <main id="main-content">
    <?php require __DIR__ . '/includes/sections/hero.php'; ?>
    <?php require __DIR__ . '/includes/sections/about.php'; ?>
    <?php require __DIR__ . '/includes/sections/safety-tips.php'; ?>
    <?php require __DIR__ . '/includes/sections/know-your-rights.php'; ?>
    <?php require __DIR__ . '/includes/sections/cyber-safety.php'; ?>
    <?php require __DIR__ . '/includes/sections/emergency-help.php'; ?>
    <?php require __DIR__ . '/includes/sections/self-defence.php'; ?>
    <?php require __DIR__ . '/includes/sections/contact.php'; ?>
  </main>

  <?php require __DIR__ . '/includes/footer.php'; ?>
  <?php require __DIR__ . '/includes/sections/modals.php'; ?>

  <script type="module" src="assets/js/app.js"></script>
</body>
</html>
