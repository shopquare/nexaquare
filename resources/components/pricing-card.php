<?php
$features = json_decode((string) ($plan['features_json'] ?? '[]'), true) ?: [];
$featured = !empty($plan['is_featured']);
?>
<article class="pricing-card<?= $featured ? ' featured' : '' ?>">
  <?php if (!empty($plan['badge_text'])): ?>
    <span class="badge-save"><?= e($plan['badge_text']) ?></span>
  <?php endif; ?>
  <h3><?= e($plan['name']) ?></h3>
  <div class="price-amount"><?= e($plan['currency']) ?><?= e(number_format((float) $plan['price'], fmod((float) $plan['price'], 1.0) === 0.0 ? 0 : 2)) ?> <span><?= e($plan['billing_cycle']) ?></span></div>
  <ul class="pricing-features">
    <?php foreach ($features as $feat): ?>
      <li><?= e($feat) ?></li>
    <?php endforeach; ?>
  </ul>
  <a class="btn <?= $featured ? 'btn-primary' : 'btn-outline' ?>" href="#hrq"><?= e($planCta ?? 'Buy Now') ?></a>
  <?php if (!empty($plan['guarantee_text'])): ?>
    <p style="font-size:12.5px; color:var(--muted); text-align:center; margin:10px 0 0;"><?= e($plan['guarantee_text']) ?></p>
  <?php endif; ?>
</article>
