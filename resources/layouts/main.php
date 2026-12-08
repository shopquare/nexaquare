<?php
$favicon = $settings['site_favicon'] ?? 'assets/images/cropped-nexa_quare_icon.webp';
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? ($settings['site_name'] ?? 'NexaQuare')) ?></title>
  <meta name="description" content="<?= e($metaDescription ?? '') ?>">
  <meta name="csrf-token" content="<?= e($csrfToken ?? '') ?>">
  <meta name="base-url" content="<?= e($baseUrl ?? '') ?>">
  <link rel="icon" href="<?= e(url($favicon)) ?>" type="image/webp">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <?php if (!empty($loadLottie)): ?>
    <script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
  <?php endif; ?>
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>

  <?php require COMPONENTS_PATH . '/header.php'; ?>

  <main id="main-content">
    <?= $content ?>
  </main>

  <?php require COMPONENTS_PATH . '/footer.php'; ?>
  <?php require COMPONENTS_PATH . '/quote-modal.php'; ?>

  <button id="backToTop" class="back-to-top" aria-label="Back to top">↑</button>
  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
