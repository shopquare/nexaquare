<?php
use App\Services\SeoService;

$favicon = $settings['site_favicon'] ?? 'assets/images/cropped-nexa_quare_icon.webp';
$seo = SeoService::buildMeta([
    'settings' => $settings ?? [],
    'pageTitle' => $pageTitle ?? null,
    'metaDescription' => $metaDescription ?? null,
    'canonicalPath' => $canonicalPath ?? null,
    'currentPath' => $currentPath ?? '/',
    'robots' => $robots ?? null,
    'ogType' => $ogType ?? 'website',
    'ogImage' => $ogImage ?? null,
    'publishedAt' => $publishedAt ?? null,
    'modifiedAt' => $modifiedAt ?? null,
    'author' => $author ?? null,
    'section' => $section ?? null,
]);

$jsonLdBlocks = [];
if (!str_contains($seo['robots'], 'noindex')) {
    $jsonLdBlocks[] = SeoService::organizationSchema($settings ?? []);
    $jsonLdBlocks[] = SeoService::websiteSchema($settings ?? []);
    if (!empty($schemas) && is_array($schemas)) {
        foreach ($schemas as $schemaItem) {
            if (is_array($schemaItem) && $schemaItem !== []) {
                $jsonLdBlocks[] = $schemaItem;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($seo['title']) ?></title>
  <meta name="description" content="<?= e($seo['description']) ?>">
  <meta name="robots" content="<?= e($seo['robots']) ?>">
  <?php if (!empty($settings['seo_google_verification'])): ?>
    <meta name="google-site-verification" content="<?= e($settings['seo_google_verification']) ?>">
  <?php endif; ?>
  <?php if (!empty($settings['seo_bing_verification'])): ?>
    <meta name="msvalidate.01" content="<?= e($settings['seo_bing_verification']) ?>">
  <?php endif; ?>
  <link rel="canonical" href="<?= e($seo['canonical']) ?>">
  <link rel="alternate" type="text/plain" title="LLMs.txt" href="<?= e(SeoService::absoluteUrl('/llms.txt')) ?>">

  <!-- Open Graph -->
  <meta property="og:locale" content="en_US">
  <meta property="og:type" content="<?= e($seo['ogType']) ?>">
  <meta property="og:title" content="<?= e($seo['title']) ?>">
  <meta property="og:description" content="<?= e($seo['description']) ?>">
  <meta property="og:url" content="<?= e($seo['canonical']) ?>">
  <meta property="og:site_name" content="<?= e($seo['siteName']) ?>">
  <meta property="og:image" content="<?= e($seo['ogImage']) ?>">
  <?php if ($seo['ogType'] === 'article'): ?>
    <?php if (!empty($seo['publishedAt'])): ?>
      <meta property="article:published_time" content="<?= e($seo['publishedAt']) ?>">
    <?php endif; ?>
    <?php if (!empty($seo['modifiedAt'])): ?>
      <meta property="article:modified_time" content="<?= e($seo['modifiedAt']) ?>">
    <?php endif; ?>
    <?php if (!empty($seo['section'])): ?>
      <meta property="article:section" content="<?= e($seo['section']) ?>">
    <?php endif; ?>
  <?php endif; ?>

  <!-- Twitter Card -->
  <meta name="twitter:card" content="<?= e($seo['twitterCard']) ?>">
  <meta name="twitter:title" content="<?= e($seo['title']) ?>">
  <meta name="twitter:description" content="<?= e($seo['description']) ?>">
  <meta name="twitter:image" content="<?= e($seo['ogImage']) ?>">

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
  <?php foreach ($jsonLdBlocks as $schemaBlock): ?>
    <script type="application/ld+json"><?= json_encode($schemaBlock, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <?php endforeach; ?>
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
