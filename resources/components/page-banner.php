<?php
$bannerTitle = $bannerTitle ?? ($page['hero_title'] ?? 'NexaQuare');
$bannerSubtitle = $bannerSubtitle ?? ($page['hero_subtitle'] ?? '');
?>
<section class="page-banner">
  <div class="container">
    <?php if (!empty($bannerEyebrow)): ?>
      <span class="eyebrow"><?= e($bannerEyebrow) ?></span>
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
