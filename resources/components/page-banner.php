<?php
$bannerTitle = $bannerTitle ?? ($page['hero_title'] ?? 'NexaQuare');
$bannerSubtitle = $bannerSubtitle ?? ($page['hero_subtitle'] ?? '');
?>
<section class="page-banner">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= e(url('/')) ?>">Home</a>
      <?php if (!empty($bannerParent['label']) && !empty($bannerParent['url'])): ?>
        <span aria-hidden="true">/</span>
        <a href="<?= e($bannerParent['url']) ?>"><?= e($bannerParent['label']) ?></a>
      <?php endif; ?>
      <span aria-hidden="true">/</span>
      <span><?= e($bannerTitle) ?></span>
    </nav>
    <?php if (!empty($bannerEyebrow)): ?>
      <div><span class="eyebrow"><?= e($bannerEyebrow) ?></span></div>
    <?php endif; ?>
    <h1><?= e($bannerTitle) ?></h1>
    <?php if ($bannerSubtitle !== ''): ?>
      <p><?= e($bannerSubtitle) ?></p>
    <?php endif; ?>
    <?php if (!empty($bannerCtaLabel) && !empty($bannerCtaUrl)): ?>
      <div style="margin-top:20px;">
        <a class="btn btn-white" href="<?= e($bannerCtaUrl) ?>"><?= e($bannerCtaLabel) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>
